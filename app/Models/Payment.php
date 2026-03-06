<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'student_id', 'amount',
        'payment_method', 'payment_status',
        'transaction_id', 'upi_id', 'payment_details'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function getMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'upi' => 'UPI Payment',
            'card' => 'Debit/Credit Card',
            'mess_balance' => 'Mess Balance',
            default => ucfirst($this->payment_method)
        };
    }
}