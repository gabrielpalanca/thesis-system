<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Subject;
use App\Models\Student; // Add this import
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    /**
     * Show the admin login form.
     */
    public function showLogin()
    {
        return view('admin.login');
    }
    
    /**
     * Handle an admin login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // attempt login using admin guard
        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        // failed – redirect to unified login page and select admin tab
        return redirect()->route('login')
            ->withErrors(['email' => 'Invalid credentials.'])
            ->with('active_tab', 'admin');
    }

    /**
     * Log the admin out of the application.
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Clear browser history by redirecting to login page with cache prevention headers
        return redirect()
            ->route('admin.login')
            ->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate, private, no-transform')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT')
            ->header('Surrogate-Control', 'no-store');
    }
    
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        $students = Student::with('latestEvaluation')->paginate(20);
        $subjects = Subject::orderBy('subject_code')->get();
        return view('admin.students.index', compact('students', 'subjects'));
    }
    
    /**
     * Show the admin profile page.
     */
    public function showProfile()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.profile', compact('admin'));
    }
    
    /**
     * Update admin profile details.
     */
    public function updateProfile(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        // Custom validation rules
        $rules = [
            'full_name' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'unique:admins,email,' . $admin->id,
                function ($attribute, $value, $fail) {
                    // Check if email ends with allowed domains
                    $allowedDomains = ['@shc.edu', '@shc.edu.ph'];
                    $valid = false;
                    
                    foreach ($allowedDomains as $domain) {
                        if (str_ends_with(strtolower($value), strtolower($domain))) {
                            $valid = true;
                            break;
                        }
                    }
                    
                    if (!$valid) {
                        $fail('The email must end with @shc.edu or @shc.edu.ph');
                    }
                },
            ],
            'role' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
        ];
        
        // Custom error messages
        $messages = [
            'full_name.required' => 'Full name is required.',
            'full_name.max' => 'Full name must not exceed 100 characters.',
            'email.required' => 'Email address is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already taken.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
        
        $validator = Validator::make($request->all(), $rules, $messages);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            // Update fields
            $admin->full_name = $request->full_name;
            $admin->email = $request->email;
            $admin->role = $request->role ?? $admin->role;
            
            // Update password if provided
            if ($request->filled('password')) {
                $admin->password = Hash::make($request->password);
            }
            
            $admin->save();
            
            return redirect()->route('admin.profile')->with('success', 'Profile updated successfully!');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update profile. Please try again.'])->withInput();
        }
    }
}