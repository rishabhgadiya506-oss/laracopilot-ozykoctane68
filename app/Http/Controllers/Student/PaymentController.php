<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    private function authCheck()
    {
        if (!session('student_logged_in')) {
            return redirect()->route('login');
        }
        return null;
    }

    public function show($orderId)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::where('id', $orderId)
            ->where('student_id', session('student_id'))
            ->where('status', 'pending')
            ->with(['items', 'timeSlot'])
            ->firstOrFail();

        $student = Student::findOrFail(session('student_id'));

        return view('student.payment', compact('order', 'student'));
    }

    public function process(Request $request, $orderId)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'payment_method' => 'required|in:upi,card,mess_balance',
            'upi_id' => 'required_if:payment_method,upi|nullable|string',
            'card_number' => 'required_if:payment_method,card|nullable|string',
            'card_name' => 'required_if:payment_method,card|nullable|string',
            'card_expiry' => 'required_if:payment_method,card|nullable|string',
            'card_cvv' => 'required_if:payment_method,card|nullable|string',
        ]);

        $order = Order::where('id', $orderId)
            ->where('student_id', session('student_id'))
            ->where('status', 'pending')
            ->firstOrFail();

        $student = Student::findOrFail(session('student_id'));

        if ($request->payment_method === 'mess_balance') {
            if ($student->mess_balance < $order->total_amount) {
                return back()->withErrors(['payment_method' => 'Insufficient mess balance. Current balance: ₹' . number_format($student->mess_balance, 2)])->withInput();
            }
            $student->decrement('mess_balance', $order->total_amount);
        }

        $transactionId = 'TXN' . strtoupper(Str::random(10));

        Payment::create([
            'order_id' => $order->id,
            'student_id' => $student->id,
            'amount' => $order->total_amount,
            'payment_method' => $request->payment_method,
            'payment_status' => 'success',
            'transaction_id' => $transactionId,
            'upi_id' => $request->upi_id,
            'payment_details' => [
                'method' => $request->payment_method,
                'timestamp' => now()->toDateTimeString(),
                'masked_info' => $request->payment_method === 'card' ? '**** **** **** ' . substr($request->card_number ?? '0000', -4) : null,
            ],
        ]);

        $order->update(['status' => 'confirmed']);

        return redirect()->route('payment.success', $orderId);
    }

    public function success($orderId)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $order = Order::where('id', $orderId)
            ->where('student_id', session('student_id'))
            ->with(['payment', 'timeSlot', 'items'])
            ->firstOrFail();

        return view('student.payment-success', compact('order'));
    }

    public function topUpBalance(Request $request)
    {
        if ($redirect = $this->authCheck()) return $redirect;

        $request->validate([
            'amount' => 'required|numeric|min:100|max:10000',
            'payment_method' => 'required|in:upi,card',
        ]);

        $student = Student::findOrFail(session('student_id'));
        $student->increment('mess_balance', $request->amount);

        return back()->with('success', '₹' . number_format($request->amount, 2) . ' added to your mess balance successfully!');
    }
}