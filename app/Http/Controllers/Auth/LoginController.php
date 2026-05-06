<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Handle a login request for both admin and student.
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required',
        ]);

        // Try admin first (by email)
        $adminCredentials = [
            'email' => $data['username'],
            'password' => $data['password'],
        ];
        
        if (filter_var($data['username'], FILTER_VALIDATE_EMAIL) && Auth::guard('admin')->attempt($adminCredentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // Try student (by email or student_no)
        $field = filter_var($data['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'student_no';
        $studentCredentials = [
            $field => $data['username'],
            'password' => $data['password'],
        ];
        
        if (Auth::guard('student')->attempt($studentCredentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('student.dashboard'));
        }

        // Failed login
        return back()->withErrors(['username' => 'Invalid credentials.'])->withInput();
    }
}