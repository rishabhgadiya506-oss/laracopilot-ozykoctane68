<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    private $credentials = [
        'admin@mess.edu' => ['password' => 'admin123', 'name' => 'Mess Administrator', 'role' => 'admin'],
        'manager@mess.edu' => ['password' => 'manager123', 'name' => 'Mess Manager', 'role' => 'manager'],
        'supervisor@mess.edu' => ['password' => 'super123', 'name' => 'Mess Supervisor', 'role' => 'supervisor'],
    ];

    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $email = $request->email;
        $password = $request->password;

        if (isset($this->credentials[$email]) && $this->credentials[$email]['password'] === $password) {
            session([
                'admin_logged_in' => true,
                'admin_name' => $this->credentials[$email]['name'],
                'admin_email' => $email,
                'admin_role' => $this->credentials[$email]['role'],
            ]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid admin credentials.']);
    }

    public function logout()
    {
        session()->forget(['admin_logged_in', 'admin_name', 'admin_email', 'admin_role']);
        return redirect()->route('admin.login');
    }
}