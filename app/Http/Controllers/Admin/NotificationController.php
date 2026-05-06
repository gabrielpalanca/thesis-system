<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Display all notifications for the admin
     */
    public function index()
    {
        // Get the logged-in admin
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        
        // Get admin ID
        $adminId = $admin->id;
        
        // CRITICAL FIX: First, ensure this admin gets ALL notifications
        // Check if there are any notifications in the database
        $allNotifications = DB::table('notifications')->get();
        
        if ($allNotifications->isNotEmpty()) {
            // Check if this admin has any notifications
            $adminNotifications = DB::table('notifications')
                ->where('user_id', $adminId)
                ->count();
            
            // If admin has no notifications but there are notifications in the DB,
            // update all notifications to this admin's ID
            if ($adminNotifications == 0 && $allNotifications->count() > 0) {
                DB::table('notifications')->update(['user_id' => $adminId]);
            }
        }
        
        // Fetch ALL notifications for this admin
        $notifications = DB::table('notifications')
            ->where('user_id', $adminId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Process notifications to ensure they have proper fields
        foreach ($notifications as $notification) {
            // Ensure status field exists
            if (!isset($notification->status) || $notification->status == null) {
                // Set default status based on type
                if ($notification->type == 'profile_edit_request') {
                    $notification->status = 'pending';
                } elseif ($notification->type == 'document_request') {
                    $notification->status = 'pending';
                } else {
                    $notification->status = 'info';
                }
            }
            
            // Format document request messages
            if ($notification->type == 'document_request') {
                $notification->message = $this->formatDocumentRequestMessage($notification->message);
            }
        }
        
        // Force no caching
        return response()
            ->view('admin.notifications', compact('notifications'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    public function destroy($id)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        
        DB::table('notifications')->where('id', $id)->delete();
        
        return back()->with('success', 'Notification deleted successfully.');
    }

    /**
     * Delete old notifications by type
     */
    public function destroyOld(Request $request)
    {
        $request->validate([
            'type' => 'required|string',
            'days' => 'nullable|integer|min:1'
        ]);
        
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        
        $days = $request->days ?? 15;
        $cutoffDate = now()->subDays($days);
        
        $deleted = DB::table('notifications')
            ->where('user_id', $admin->id)
            ->where('type', $request->type)
            ->where('created_at', '<', $cutoffDate)
            ->delete();
        
        return back()->with('success', "Deleted {$deleted} old {$request->type} notifications.");
    }   
    
    /**
     * Approve a profile edit request
     */
    public function approve($id)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        
        $notification = DB::table('notifications')->where('id', $id)->first();
        
        if (!$notification) {
            return back()->with('error', 'Notification not found.');
        }
        
        // Check if it's a profile edit request
        if ($notification->type !== 'profile_edit_request') {
            return back()->with('error', 'This notification cannot be approved.');
        }
        
        try {
            DB::table('notifications')
                ->where('id', $id)
                ->update([
                    'status' => 'approved',
                    'updated_at' => now()
                ]);
            
            // Extract student info from message - improved regex
            preg_match('/\((.*?)\)/', $notification->message, $matches);
            
            if (isset($matches[1])) {
                $studentNo = $matches[1];
                $student = DB::table('students')->where('student_no', $studentNo)->first();
                
                if ($student) {
                    DB::table('notifications')->insert([
                        'user_id' => $student->id,
                        'type' => 'profile_edit_approved',
                        'message' => "✅ Your profile edit request has been APPROVED. You can now update your profile information.",
                        'status' => 'approved',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
            
            return back()->with('success', 'Profile edit request approved successfully.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to approve request. Please try again.');
        }
    }
    
    /**
     * Reject a profile edit request
     */
    public function reject($id)
    {
        $admin = Auth::guard('admin')->user();
        
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        
        $notification = DB::table('notifications')->where('id', $id)->first();
        
        if (!$notification) {
            return back()->with('error', 'Notification not found.');
        }
        
        if ($notification->type !== 'profile_edit_request') {
            return back()->with('error', 'This notification cannot be rejected.');
        }
        
        try {
            DB::table('notifications')
                ->where('id', $id)
                ->update([
                    'status' => 'rejected',
                    'updated_at' => now()
                ]);
            
            // Extract student info from message
            preg_match('/\((.*?)\)/', $notification->message, $matches);
            
            if (isset($matches[1])) {
                $studentNo = $matches[1];
                $student = DB::table('students')->where('student_no', $studentNo)->first();
                
                if ($student) {
                    DB::table('notifications')->insert([
                        'user_id' => $student->id,
                        'type' => 'profile_edit_rejected',
                        'message' => "❌ Your profile edit request has been REJECTED. Please contact the admin for more information.",
                        'status' => 'rejected',
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }
            
            return back()->with('success', 'Profile edit request rejected.');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to reject request. Please try again.');
        }
    }
    
    /**
     * Format document request message to show proper semester labels
     */
    private function formatDocumentRequestMessage($message)
    {
        // Check if message contains "Semester 3" and replace with "Summer"
        if (strpos($message, 'Semester 3') !== false) {
            return str_replace('Semester 3', 'Summer', $message);
        }
        
        // Also check for patterns like "Year X, Semester 3"
        if (preg_match('/(Year \d+), Semester 3/', $message, $matches)) {
            return str_replace('Semester 3', 'Summer', $message);
        }
        
        return $message;
    }
}