<?php
// app/Http/Controllers/Admin/IncGradeController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Services\IncGradeService;
use App\Services\PrerequisiteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IncGradeController extends Controller
{
    protected $incService;
    protected $prereqService;
    
    public function __construct(IncGradeService $incService, PrerequisiteService $prereqService)
    {
        $this->incService = $incService;
        $this->prereqService = $prereqService;
    }
    
    /**
     * Display all INC grades (active students only)
     */
    public function index(Request $request)
    {
        // Base query - only show INCs for active students
        $query = Grade::with(['student', 'subject', 'gradedBy'])
            ->where('grade_status', 'Incomplete')
            ->whereHas('student', function($q) {
                $q->whereNotIn('academic_status', ['Dismissed', 'Graduated'])
                  ->where('enrollment_status', '!=', 'Dropped');
            });
        
        // Filter by status
        if ($request->has('status')) {
            switch ($request->status) {
                case 'active':
                    $query->activeInc();
                    break;
                case 'expired':
                    $query->expiredInc();
                    break;
                case 'completed':
                    $query->completedInc();
                    break;
                case 'expiring':
                    $query->expiringSoon();
                    break;
                case 'critical':
                    $query->expiringSoon(7);
                    break;
            }
        }
        
        // Filter by student
        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }
        
        // Filter by subject
        if ($request->filled('subject_code')) {
            $query->where('subject_code', $request->subject_code);
        }
        
        // Filter by school year
        if ($request->filled('school_year')) {
            $query->where('school_year', $request->school_year);
        }
        
        $incGrades = $query->orderBy('created_at', 'desc')->paginate(20);
        $stats = $this->incService->getIncStats();
        
        // Get filter data - ONLY active students for dropdown
        $students = Student::whereNotIn('academic_status', ['Dismissed', 'Graduated'])
            ->where('enrollment_status', '!=', 'Dropped')
            ->orderBy('lastname')
            ->get(['id', 'firstname', 'lastname', 'student_no']);
        
        $subjects = Subject::orderBy('subject_code')->get(['subject_code', 'subject_name']);
        $schoolYears = $this->getSchoolYears();
        
        return view('admin.inc.index', compact('incGrades', 'stats', 'students', 'subjects', 'schoolYears'));
    }
    
    /**
     * Show INC grade details
     */
    public function show($id)
    {
        $grade = Grade::with([
            'student', 
            'subject', 
            'gradedBy',
            'incCompletedBy',
            'originalGrade',
            'retakeGrades'
        ])->findOrFail($id);
        
        // Check if this INC blocks any subjects (only if active)
        $blockedSubjects = [];
        if ($grade->grade_status === 'Incomplete' && !$grade->inc_completed_at) {
            $blockedSubjects = $this->getBlockedSubjects($grade->student_id, $grade->subject_code);
        }
        
        return view('admin.inc.show', compact('grade', 'blockedSubjects'));
    }
    
    /**
     * Show form to complete INC
     */
    public function completeForm($id)
    {
        $grade = Grade::with(['student', 'subject'])->findOrFail($id);
        
        if ($grade->grade_status !== 'Incomplete') {
            return redirect()->route('admin.inc.index')
                ->with('error', 'This grade is not an INC.');
        }
        
        if ($grade->inc_completed_at) {
            return redirect()->route('admin.inc.show', $id)
                ->with('error', 'This INC has already been completed.');
        }
        
        return view('admin.inc.complete', compact('grade'));
    }
    
    /**
     * Complete an INC grade
     */
    public function complete(Request $request, $id)
    {
        $validated = $request->validate([
            'final_grade' => 'required|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
        ]);
        
        try {
            $grade = $this->incService->completeInc(
                $id,
                $validated['final_grade'],
                Auth::guard('admin')->id(),
                $validated['remarks'] ?? null
            );
            
            $status = $grade->grade_status === 'Passed' ? 'PASSED' : 'FAILED';
            
            return redirect()->route('admin.inc.show', $id)
                ->with('success', "INC grade completed successfully. Student {$status} the subject with grade {$validated['final_grade']}.");
                
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to complete INC: ' . $e->getMessage());
        }
    }
    
    /**
     * Process expired INCs manually
     */
    public function processExpired()
    {
        $result = $this->incService->processExpiredInc();
        
        return redirect()->route('admin.inc.index')
            ->with('success', "Processed {$result['total']} expired INC grade(s). {$result['failed']} converted to Failed.");
    }
    
    /**
     * Send expiration reminders
     */
    public function sendReminders()
    {
        $sent = $this->incService->sendExpirationReminders();
        
        return redirect()->route('admin.inc.index')
            ->with('success', "Sent expiration reminders for {$sent} INC grade(s).");
    }
    
    /**
     * Get student INC summary (AJAX)
     */
    public function studentSummary($studentId)
    {
        $summary = $this->incService->getStudentIncSummary($studentId);
        
        return response()->json($summary);
    }
    
    /**
     * Check prerequisites for a subject (with INC awareness)
     */
    public function checkPrerequisites(Request $request, $studentId, $subjectCode)
    {
        $student = Student::findOrFail($studentId);
        $result = app(PrerequisiteService::class)->checkPrerequisitesWithInc($student, $subjectCode);
        
        return response()->json($result);
    }
    
    /**
     * Bulk grant INC (from grade import)
     */
    public function bulkStore(Request $request)
    {
        $validated = $request->validate([
            'incs' => 'required|array',
            'incs.*.student_id' => 'required|exists:students,id',
            'incs.*.subject_code' => 'required|exists:subjects,subject_code',
            'incs.*.school_year' => 'required|string',
            'incs.*.semester' => 'required|integer|in:1,2,3',
            'incs.*.remarks' => 'nullable|string',
        ]);
        
        $successCount = 0;
        $failCount = 0;
        $errors = [];
        
        foreach ($validated['incs'] as $incData) {
            try {
                $this->incService->grantInc(
                    $incData['student_id'],
                    $incData['subject_code'],
                    $incData['school_year'],
                    $incData['semester'],
                    $incData['remarks'] ?? null,
                    Auth::guard('admin')->id()
                );
                $successCount++;
            } catch (\Exception $e) {
                $failCount++;
                $errors[] = "Student {$incData['student_id']}, Subject {$incData['subject_code']}: " . $e->getMessage();
            }
        }
        
        if ($failCount > 0) {
            return redirect()->route('admin.inc.index')
                ->with('warning', "Granted {$successCount} INC(s). Failed: {$failCount}. Check logs for details.")
                ->with('errors_detail', $errors);
        }
        
        return redirect()->route('admin.inc.index')
            ->with('success', "Successfully granted {$successCount} INC grade(s).");
    }
    
    /**
     * Get subjects blocked by this INC
     */
    private function getBlockedSubjects($studentId, $incSubjectCode)
    {
        $subjects = Subject::whereIn('subject_code', function($query) use ($incSubjectCode) {
            $query->select('subject_code')
                  ->from('prerequisites')
                  ->where('prerequisite_code', $incSubjectCode)
                  ->where('is_strict', true);
        })->get();
        
        $blocked = [];
        foreach ($subjects as $subject) {
            $blocked[] = [
                'subject_code' => $subject->subject_code,
                'subject_name' => $subject->subject_name,
                'year_level' => $subject->year_level,
                'semester' => $subject->semester,
            ];
        }
        
        return $blocked;
    }
    
    /**
     * Get school years for dropdown
     */
    private function getSchoolYears()
    {
        $years = [];
        $current = date('Y');
        for ($i = 2; $i >= -2; $i--) {
            $start = $current + $i;
            $years[] = $start . '-' . ($start + 1);
        }
        return $years;
    }
}