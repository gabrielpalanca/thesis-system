<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentAuthController extends Controller
{
    /**
     * Show the student login form.
     */
    public function showLogin()
    {
        // display the shared login page selecting the student tab
        return redirect()->route('login')->with('active_tab', 'student');
    }

    /**
     * Handle student login
     */
    public function login(Request $request)
    {
        $request->validate([
            'student_no' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('student_no', 'password');

        if (Auth::guard('student')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/student/dashboard');
        }

        return back()->withErrors([
            'student_no' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    /**
     * Log the student out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // FIXED: Redirect to unified login page, not student.login
        return redirect()
            ->route('login')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private, no-transform')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }
}