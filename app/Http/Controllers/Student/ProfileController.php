<?php
// app/Http/Controllers/Student/ProfileController.php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use App\Models\Evaluation;

class ProfileController extends Controller
{
    public function showProfile()
    {
        $student = Auth::user();
        
        // Check if there's an approved profile edit request
        $hasApprovedRequest = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('type', 'profile_edit_approved')
            ->where('status', 'approved')
            ->exists();
        
        // Check if there's a pending request
        $pendingRequest = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('type', 'profile_edit_request')
            ->where('status', 'pending')
            ->exists();
        
        return view('student.profile', compact('student', 'hasApprovedRequest', 'pendingRequest'));
    }
    
    public function updateProfile(Request $request)
    {
        $student = Auth::user();
        
        // Check if student has approval to edit profile
        $hasApprovedRequest = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('type', 'profile_edit_approved')
            ->where('status', 'approved')
            ->exists();
        
        if (!$hasApprovedRequest) {
            return back()->with('error', 'You do not have permission to edit your profile. Please request approval from admin.');
        }
        
        // Validation rules
        $rules = [
            'email' => [
                'nullable',
                'email',
                function ($attribute, $value, $fail) {
                    if ($value) {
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
                    }
                },
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ];
        
        $messages = [
            'email.email' => 'Please enter a valid email address.',
            'password.min' => 'Password must be at least 8 characters.',
            'password.confirmed' => 'Password confirmation does not match.',
        ];
        
        $validator = Validator::make($request->all(), $rules, $messages);
        
        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        try {
            if ($request->filled('email')) {
                $student->email = $request->email;
            }
            
            if ($request->filled('password')) {
                $student->password = Hash::make($request->password);
            }
            
            $student->save();
            $student->refresh();
            
            // Mark the approval notification as used
            DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'profile_edit_approved')
                ->where('status', 'approved')
                ->update(['status' => 'completed']);
            
            return back()->with('success', 'Profile updated successfully!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update profile. Please try again.');
        }
    }
    
    public function requestProfileEdit(Request $request)
    {
        $student = Auth::user();
        
        // Check if there's already a pending request
        $existingRequest = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('type', 'profile_edit_request')
            ->where('status', 'pending')
            ->exists();
        
        if ($existingRequest) {
            return back()->with('error', 'You already have a pending profile edit request. Please wait for admin approval.');
        }
        
        // UPDATED: Get admin by email (admin@shc.edu.ph)
        $admin = DB::table('admins')->where('email', 'admin@shc.edu.ph')->first();
        
        if ($admin) {
            // Create notification for admin with pending status
            DB::table('notifications')->insert([
                'user_id' => $admin->id,
                'type' => 'profile_edit_request',
                'message' => "✏️ Profile Edit Request: {$student->full_name} ({$student->student_no}) wants to update their profile",
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            return back()->with('success', 'Profile edit request sent to admin!');
        }
        
        return back()->with('error', 'Could not send request. Please try again later.');
    }
    
    /**
     * Check for failing subjects and create academic alerts
     */
    public function checkAcademicAlerts()
    {
        $student = Auth::user();
        
        if (!$student) {
            return;
        }
        
        // Get failing grades (grade below 75)
        $failingGrades = DB::table('grades')
            ->where('student_id', $student->id)
            ->where('grade', '<', 75)
            ->whereNotNull('grade')
            ->get();
        
        // Create alert for failing subjects
        if ($failingGrades->count() > 0) {
            $subjectList = $failingGrades->pluck('subject_code')->unique()->implode(', ');
            
            // Check if alert already exists (within last 7 days)
            $existingAlert = DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'academic_alert')
                ->where('message', 'like', '%failing%')
                ->where('created_at', '>', now()->subDays(7))
                ->exists();
            
            if (!$existingAlert) {
                DB::table('notifications')->insert([
                    'user_id' => $student->id,
                    'type' => 'academic_alert',
                    'message' => "⚠️ You have failing grades in: {$subjectList}. Please consult with your advisor.",
                    'status' => 'unread',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        
        // Check for incomplete subjects (INC)
        $incompleteGrades = DB::table('grades')
            ->where('student_id', $student->id)
            ->where('grade_status', 'Incomplete')
            ->get();
        
        if ($incompleteGrades->count() > 0) {
            $subjectList = $incompleteGrades->pluck('subject_code')->unique()->implode(', ');
            
            $existingIncAlert = DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'academic_alert')
                ->where('message', 'like', '%incomplete%')
                ->where('created_at', '>', now()->subDays(7))
                ->exists();
            
            if (!$existingIncAlert) {
                DB::table('notifications')->insert([
                    'user_id' => $student->id,
                    'type' => 'academic_alert',
                    'message' => "⚠️ You have incomplete grades in: {$subjectList}. Please complete these subjects.",
                    'status' => 'unread',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
        
        // Get subjects that need to be retaken
        $subjectsForRetake = DB::table('grades')
            ->where('student_id', $student->id)
            ->where('grade', '<', 75)
            ->whereNotNull('grade')
            ->get();
        
        if ($subjectsForRetake->count() > 0) {
            $subjectList = $subjectsForRetake->pluck('subject_code')->unique()->implode(', ');
            
            $existingRetakeAlert = DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'academic_alert')
                ->where('message', 'like', '%retake%')
                ->where('created_at', '>', now()->subDays(7))
                ->exists();
            
            if (!$existingRetakeAlert) {
                DB::table('notifications')->insert([
                    'user_id' => $student->id,
                    'type' => 'academic_alert',
                    'message' => "📚 You need to retake the following subjects: {$subjectList}",
                    'status' => 'unread',
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }
        }
    }
    
    /**
     * Display notifications for the student
     */
    public function notifications()
    {
        $student = Auth::user();
        
        // Check for academic alerts before displaying
        $this->checkAcademicAlerts();
        
        $notifications = DB::table('notifications')
            ->where('user_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Convert created_at strings to Carbon objects for date formatting
        foreach ($notifications as $notification) {
            $notification->created_at = Carbon::parse($notification->created_at);
        }
        
        return view('student.notifications', compact('notifications'));
    }
    
    /**
     * Delete a specific notification
     */
    public function deleteNotification($id)
    {
        $student = Auth::user();
        
        $notification = DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $student->id)
            ->first();
        
        if (!$notification) {
            return back()->with('error', 'Notification not found.');
        }
        
        DB::table('notifications')->where('id', $id)->delete();
        
        return back()->with('success', 'Notification deleted successfully.');
    }

    /**
     * Delete all read notifications
     */
    public function deleteReadNotifications()
    {
        $student = Auth::user();
        
        $deleted = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('status', 'read')
            ->delete();
        
        return back()->with('success', "Deleted {$deleted} read notifications.");
    }

    /**
     * Delete notifications older than specified days
     */
    public function deleteOldNotifications(Request $request)
    {
        $request->validate([
            'days' => 'nullable|integer|min:1'
        ]);
        
        $student = Auth::user();
        $days = $request->days ?? 30;
        $cutoffDate = now()->subDays($days);
        
        $deleted = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('created_at', '<', $cutoffDate)
            ->delete();
        
        return back()->with('success', "Deleted {$deleted} old notifications.");
    }
    
    /**
     * Mark a notification as read
     */
    public function markAsRead($id)
    {
        $student = Auth::user();
        
        DB::table('notifications')
            ->where('id', $id)
            ->where('user_id', $student->id)
            ->update(['status' => 'read']);
        
        return response()->json(['success' => true]);
    }
    
    /**
     * Request a document with cooldown protection - UPDATED for admin@shc.edu.ph
     */
    public function requestDocument(Request $request)
    {
        $request->validate([
            'academic_option' => 'required|string'
        ]);
        
        $student = Auth::user();
        
        // ============ COOLDOWN CHECK ============
        $cooldownPeriod = 60; // 60 seconds
        
        // Check if student has a recent document request confirmation
        $recentRequest = DB::table('notifications')
            ->where('user_id', $student->id)
            ->where('type', 'request_confirmation')
            ->where('created_at', '>', now()->subSeconds($cooldownPeriod))
            ->first();
        
        if ($recentRequest) {
            $secondsLeft = now()->diffInSeconds($recentRequest->created_at->addSeconds($cooldownPeriod));
            return back()
                ->with('cooldown', "Please wait {$secondsLeft} seconds before sending another request.")
                ->withInput();
        }
        // ========================================
        
        // UPDATED: Get admin by email (admin@shc.edu.ph)
        $admin = DB::table('admins')->where('email', 'admin@shc.edu.ph')->first();
        
        if ($admin) {
            // Parse the academic option (format: YYYY-YYYY-year-semester)
            $optionParts = explode('-', $request->academic_option);
            
            // Initialize variables
            $academicYear = '';
            $yearLevel = '';
            $semester = '';
            
            // Handle different formats
            if (count($optionParts) >= 3) {
                // Check if academic year has hyphen (e.g., 2026-2027)
                if (count($optionParts) == 4) {
                    // Format: 2026-2027-1-1
                    $academicYear = $optionParts[0] . '-' . $optionParts[1];
                    $yearLevel = $optionParts[2];
                    $semester = $optionParts[3];
                } else {
                    // Format: 2026-2027-1-1 (alternative)
                    $academicYear = $optionParts[0];
                    $yearLevel = $optionParts[1];
                    $semester = $optionParts[2];
                }
            } else {
                // Fallback
                $academicYear = $student->academic_year ?? date('Y') . '-' . (date('Y') + 1);
                $yearLevel = $student->year_level;
                $semester = 1;
            }
            
            // Create semester label for display
            $semesterLabel = match((int)$semester) {
                1 => 'Semester 1',
                2 => 'Semester 2',
                3 => 'Summer',
                default => "Semester {$semester}"
            };
            
            // Create notification for ADMIN (admin@shc.edu.ph)
            DB::table('notifications')->insert([
                'user_id' => $admin->id,
                'type' => 'document_request',
                'message' => "📄 Document Request: {$student->full_name} ({$student->student_no}) requested documents for {$academicYear} - Year {$yearLevel}, {$semesterLabel}",
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            
            // Create confirmation notification for STUDENT
            DB::table('notifications')->insert([
                'user_id' => $student->id,
                'type' => 'request_confirmation',
                'message' => "✅ Your document request for {$academicYear} - Year {$yearLevel}, {$semesterLabel} has been sent to the admin.",
                'status' => 'sent',
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
        
        return redirect()->route('student.profile')->with('success', 'Document request submitted successfully!');
    }
    
    /**
     * Show the request document form
     * FIXED: Use student's academic_year to calculate enrollment year
     */
    public function showRequestDocument()
    {
        $student = Auth::user();
        
        // Generate academic options
        $options = [];
        
        // Get student's current academic year (e.g., 2029-2030)
        $currentAcademicYear = $student->academic_year;
        
        // If academic_year is not set, use current date
        if (!$currentAcademicYear) {
            $currentAY = \App\Models\AcademicYear::where('is_current', true)->first();
            $currentAcademicYear = $currentAY ? $currentAY->school_year : date('Y') . '-' . (date('Y') + 1);
        }
        
        // Parse the start year of current academic year
        $currentStartYear = (int)substr($currentAcademicYear, 0, 4);
        
        // Get student's current year level
        $currentYearLevel = $student->year_level;
        
        // Calculate enrollment start year
        // If current year level is 4, enrollment year is currentStartYear - 3
        // If current year level is 3, enrollment year is currentStartYear - 2
        // etc.
        $enrollmentStartYear = $currentStartYear - ($currentYearLevel - 1);
        
        // Generate academic years from enrollment to current
        $academicYears = [];
        for ($year = $enrollmentStartYear; $year <= $currentStartYear; $year++) {
            $academicYears[] = $year . '-' . ($year + 1);
        }
        
        // For each academic year, generate the corresponding year level
        foreach ($academicYears as $index => $academicYear) {
            // Year level: 1st year = first academic year, 2nd year = second, etc.
            $yearLevel = $index + 1;
            
            // Only include year levels up to 4
            if ($yearLevel > 4) {
                continue;
            }
            
            // For each year level, include all 3 semesters
            for ($sem = 1; $sem <= 3; $sem++) {
                $semesterLabel = match($sem) {
                    1 => 'First Semester',
                    2 => 'Second Semester',
                    3 => 'Summer',
                    default => "Semester {$sem}"
                };
                
                $options[] = [
                    'academic_year' => $academicYear,
                    'year_level' => $yearLevel,
                    'semester' => $sem,
                    'semester_label' => $semesterLabel,
                    'display_text' => "{$academicYear} - Year {$yearLevel}, {$semesterLabel}"
                ];
            }
        }
        
        // Sort options by academic year (descending) and then by year level (descending)
        usort($options, function($a, $b) {
            if ($a['academic_year'] != $b['academic_year']) {
                return strcmp($b['academic_year'], $a['academic_year']);
            }
            if ($a['year_level'] != $b['year_level']) {
                return $b['year_level'] - $a['year_level'];
            }
            return $a['semester'] - $b['semester'];
        });
        
        return view('student.request_document', compact('options'));
    }
}