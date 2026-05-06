<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Grade;
use App\Models\Course;
use App\Models\Evaluation;
use App\Models\EvaluationResult;
use App\Services\EnrollmentStatusService;
use App\Services\PrerequisiteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    /**
     * Show request document page with academic year/semester dropdown.
     */
    public function showRequestDocument(Request $request)
    {
        $student = auth()->guard('student')->user();
        $options = [
            [
                'year_level' => $student->year_level,
                'semester' => $student->semester,
                'academic_year' => $student->academic_year,
            ]
        ];
        return view('student.request_document', compact('options'));
    }
    
    /**
     * Check prerequisites for a subject before adding
     */
    public function checkPrerequisites(Request $request, $id)
    {
        $request->validate([
            'subject_code' => 'required|exists:subjects,subject_code'
        ]);
        
        $student = Student::findOrFail($id);
        $prerequisiteService = new PrerequisiteService();
        
        $check = $prerequisiteService->checkPrerequisites($student, $request->subject_code);
        
        return response()->json($check);
    }

    /**
     * Handle student document request and notify admin.
     */
    public function requestDocument(Request $request)
    {
        $student = auth()->guard('student')->user();
        $academic_option = $request->input('academic_option');
        DB::table('notifications')->insert([
            'user_id' => 1,
            'type' => 'document_request',
            'message' => 'Student ' . $student->full_name . ' requested a document for ' . $academic_option . '.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('student.request_document')->with('success', 'Document request sent to admin.');
    }

    /**
     * Handle student profile edit request and notify admin.
     */
    public function requestProfileEdit(Request $request)
    {
        $student = auth()->guard('student')->user();
        DB::table('notifications')->insert([
            'user_id' => 1,
            'type' => 'profile_edit_request',
            'message' => 'Student ' . $student->full_name . ' requested a profile edit.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return redirect()->route('student.profile')->with('success', 'Profile edit request sent to admin.');
    }

    /**
     * Update student profile details.
     */
    public function updateProfile(Request $request)
    {
        $student = auth()->guard('student')->user();
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'year_level' => 'required|integer|min:1|max:4',
            'semester' => 'required|integer|min:1|max:3',
            'academic_year' => 'required|string|max:9',
            'password' => 'nullable|string|min:6',
        ]);
        $student->full_name = $validated['full_name'];
        $student->email = $validated['email'];
        $student->year_level = $validated['year_level'];
        $student->semester = $validated['semester'];
        $student->academic_year = $validated['academic_year'];
        if (!empty($validated['password'])) {
            $student->password = $validated['password'];
        }
        $student->save();
        return redirect()->route('student.profile')->with('success', 'Profile updated successfully.');
    }
    
    /**
     * Display a listing of ACTIVE students (Regular, Irregular, Probationary, For Dismissal)
     */
    public function index()
    {
        $students = Student::whereIn('academic_status', ['Regular', 'Irregular', 'Probationary', 'For Dismissal'])
            ->with('latestEvaluation')
            ->paginate(20);
        $courses = Course::all();
        $subjects = Subject::orderBy('subject_code')->get();
        $academicYears = \App\Models\AcademicYear::orderBy('school_year', 'desc')->get();
        
        return view('admin.students.index', compact('students', 'courses', 'subjects', 'academicYears'));
    }

    /**
     * Display alumni & inactive students (Graduated, Dropped)
     */
    public function alumni()
    {
        $students = Student::whereIn('academic_status', ['Graduated'])
            ->orWhere('enrollment_status', 'Dropped')
            ->with('latestEvaluation')
            ->paginate(20);
        $courses = Course::all();
        $subjects = Subject::orderBy('subject_code')->get();
        $totalAlumni = Student::whereIn('academic_status', ['Graduated'])->count();
        $totalDropped = Student::where('enrollment_status', 'Dropped')->count();
        
        return view('admin.students.alumni', compact('students', 'courses', 'subjects', 'totalAlumni', 'totalDropped'));
    }

    /**
     * Display filtered students based on evaluation status
     */
    public function filtered($type, Request $request)
    {
        $query = Student::query();
        
        switch ($type) {
            case 'active':
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary']);
                $title = 'Active Students';
                break;
                
            case 'passers':
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereHas('latestEvaluation', function($q) {
                          $q->where('overall_status', 'QUALIFIED_TO_PROCEED');
                      });
                $title = 'Qualified Students (Passers)';
                break;
                
            case 'at-risk':
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereHas('latestEvaluation', function($q) {
                          $q->where('overall_status', 'NOT_QUALIFIED');
                      });
                $title = 'At Risk Students';
                break;
                
            case 'evaluated-today':
                $today = now()->toDateString();
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereHas('evaluations', function($q) use ($today) {
                          $q->whereDate('created_at', $today);
                      });
                $title = 'Students Evaluated Today';
                break;
                
            case 'conditional':
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereHas('latestEvaluation', function($q) {
                          $q->where('overall_status', 'CONDITIONAL_PROCEED');
                      });
                $title = 'Conditional Students';
                break;
                
            case 'probation':
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereHas('latestEvaluation', function($q) {
                          $q->where('overall_status', 'ACADEMIC_PROBATION');
                      });
                $title = 'Students on Probation';
                break;
                
            case 'dismissal':
                $query->whereHas('latestEvaluation', function($q) {
                    $q->where('overall_status', 'FOR_DISMISSAL');
                });
                $title = 'For Dismissal Students';
                break;
                
            case 'unassessed':
                $currentAY = \App\Models\AcademicYear::where('is_current', true)->first();
                $schoolYear = $currentAY ? $currentAY->school_year : date('Y') . '-' . (date('Y') + 1);
                $query->whereIn('academic_status', ['Regular', 'Irregular', 'Probationary'])
                      ->whereDoesntHave('latestEvaluation');
                $title = 'Unassessed Students';
                break;
                
            default:
                return redirect()->route('admin.students.index');
        }
        
        $students = $query->with('latestEvaluation')->paginate(20);
        $courses = Course::all();
        $subjects = Subject::orderBy('subject_code')->get();
        $filterType = $type;
        $pageTitle = $title;
        
        return view('admin.students.filtered', compact('students', 'courses', 'subjects', 'filterType', 'pageTitle'));
    }
    
    /**
     * Display dismissal management page with confirm drop functionality
     */
    public function dismissalManagement(Request $request)
    {
        $students = Student::where('academic_status', 'For Dismissal')
            ->whereHas('latestEvaluation', function($q) {
                $q->where('overall_status', 'FOR_DISMISSAL');
            })
            ->where('enrollment_status', '!=', 'Dropped')
            ->with('latestEvaluation')
            ->paginate(20);
        
        $courses = Course::all();
        
        return view('admin.students.dismissal', compact('students', 'courses'));
    }
    
    /**
     * Auto-process INC records when student is dropped/dismissed
     */
    private function autoProcessIncOnDrop($studentId)
    {
        $incGrades = Grade::where('student_id', $studentId)
            ->where('grade_status', 'Incomplete')
            ->whereNull('inc_completed_at')
            ->get();
        
        $processedCount = 0;
        
        foreach ($incGrades as $inc) {
            $inc->update([
                'grade' => 65,
                'final_grade' => 65,
                'grade_status' => 'Failed',
                'units_earned' => 0,
                'inc_completed_at' => now(),
                'inc_completed_by' => Auth::guard('admin')->id(),
                'inc_remarks' => ($inc->inc_remarks ? $inc->inc_remarks . ' | ' : '') . 'Auto-completed due to student dismissal/drop',
            ]);
            
            DB::table('notifications')->insert([
                'user_id' => $studentId,
                'type' => 'inc_auto_completed',
                'message' => "⚠️ Your INC in {$inc->subject_code} has been auto-completed as FAILED because your enrollment has been dropped/dismissed.",
                'status' => 'unread',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            
            $processedCount++;
        }
        
        return $processedCount;
    }
    
    /**
     * Confirm drop a student (mark as dismissed and moved to alumni)
     */
    public function confirmDrop($id, Request $request)
    {
        try {
            DB::beginTransaction();
            
            $student = Student::findOrFail($id);
            
            // AUTO-PROCESS INC RECORDS BEFORE DROPPING
            $processedIncCount = $this->autoProcessIncOnDrop($id);
            
            // Update student status to Dismissed and Dropped
            $student->academic_status = 'Dismissed';
            $student->enrollment_status = 'Dropped';
            $student->save();
            
            Log::info('Student dismissed', [
                'student_id' => $student->id,
                'student_no' => $student->student_no,
                'full_name' => $student->full_name,
                'inc_processed' => $processedIncCount,
                'dismissed_by' => Auth::guard('admin')->id(),
                'dismissed_at' => now()
            ]);
            
            DB::commit();
            
            $from = $request->input('from', 'dismissal');
            
            $message = 'Student "' . $student->full_name . '" has been dismissed successfully.';
            if ($processedIncCount > 0) {
                $message .= " {$processedIncCount} INC record(s) were automatically marked as FAILED.";
            }
            
            if ($from === 'dismissal') {
                return redirect()->route('admin.students.dismissal')
                    ->with('success', $message);
            }
            
            return redirect()->route('admin.students.alumni')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to dismiss student: ' . $e->getMessage());
            return back()->with('error', 'Failed to dismiss student. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new student.
     */
    public function create()
    {
        $courses = Course::all();
        return view('admin.students.create', compact('courses'));
    }

    /**
     * Store a newly created student in storage.
     */    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_no'  => 'required|string|regex:/^[0-9]{2}-[0-9]{4}$/|unique:students,student_no',
            'firstname'   => 'required|string|max:50|regex:/^[a-zA-Z\s\'-]+$/',
            'middlename'  => 'nullable|string|max:50|regex:/^[a-zA-Z\s\'-]*$/',
            'lastname'    => 'required|string|max:50|regex:/^[a-zA-Z\s\'-]+$/',
            'email'       => [
                'required',
                'email',
                'unique:students,email',
                'regex:/^[^@]+@shc\.edu\.ph$/'
            ],
            'password'    => 'required|string|min:6',
            'course_code' => 'required|string|max:20|exists:courses,course_code',
            'year_level'  => 'required|integer|min:1|max:4',
            'semester'    => 'required|integer|min:1|max:3',
            'academic_year' => 'required|string|regex:/^\d{4}-\d{4}$/',
        ], [
            'student_no.regex' => 'Student number must be in format XX-XXXX (e.g., 26-0005).',
            'firstname.regex'  => 'First name may only contain letters, spaces, hyphens, and apostrophes.',
            'middlename.regex' => 'Middle name may only contain letters, spaces, hyphens, and apostrophes.',
            'lastname.regex'   => 'Last name may only contain letters, spaces, hyphens, and apostrophes.',
            'email.regex'      => 'Email must be from the domain @shc.edu.ph.',
            'academic_year.regex' => 'Academic year must be in the format YYYY-YYYY (e.g., 2023-2024).',
            'course_code.exists' => 'The selected course does not exist in the system.',
        ]);

        try {
            $academicYear = $validated['academic_year'];
            $existingYear = \App\Models\AcademicYear::where('school_year', $academicYear)->first();
            
            if (!$existingYear) {
                \App\Models\AcademicYear::create([
                    'school_year' => $academicYear,
                    'semester' => 1,
                    'year_level' => 1,
                    'is_current' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::beginTransaction();

            $fullName = trim($validated['firstname'] . ' ' . ($validated['middlename'] ?? '') . ' ' . $validated['lastname']);
            $fullName = preg_replace('/\s+/', ' ', $fullName);

            $student = Student::create([
                'student_no'    => $validated['student_no'],
                'firstname'     => $validated['firstname'],
                'middlename'    => $validated['middlename'],
                'lastname'      => $validated['lastname'],
                'full_name'     => $fullName,
                'email'         => $validated['email'],
                'password'      => $validated['password'],
                'course_code'   => $validated['course_code'],
                'year_level'    => $validated['year_level'],
                'semester'      => $validated['semester'],
                'academic_year' => $validated['academic_year'],
                'cumulative_gpa' => 0.00,
                'total_units_earned' => 0,
                'total_units_enrolled' => 0,
                'enrollment_status' => 'Not Enrolled',
                'academic_status' => 'Regular',
                'is_graduating' => false,
                'max_units_allowed' => 20,
            ]);

            DB::commit();

            return redirect()->route('admin.students.show', $student->id)
                ->with('success', 'Student created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create student: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while saving the student. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified student.
     */
    public function show($id, Request $request)
    {
        $student = Student::findOrFail($id);

        $defaultSchoolYear = $student->academic_year ?? date('Y') . '-' . (date('Y') + 1);
        $defaultSemester = $student->semester;

        $student->load(['grades' => function ($query) use ($defaultSchoolYear, $defaultSemester) {
            $query->where('school_year', $defaultSchoolYear)
                  ->where('semester', $defaultSemester);
        }]);

        $curriculumSubjects = Subject::whereIn('subject_code', function ($query) use ($student) {
            $query->select('subject_code')
                  ->from('curriculum_structure')
                  ->where('course_code', $student->course_code)
                  ->where('year_level', $student->year_level)
                  ->where('semester', $student->semester);
        })->get();

        $displaySubjects = $curriculumSubjects->sortBy('subject_code')->values();

        $allGrades = Grade::where('student_id', $student->id)->get()->keyBy('subject_code');

        $curriculumSubjectsAll = Subject::whereIn('subject_code', function ($query) use ($student) {
            $query->select('subject_code')
                  ->from('curriculum_structure')
                  ->where('course_code', $student->course_code);
        })->orderBy('year_level')->orderBy('semester')->orderBy('subject_code')->get();

        $creditedSubjects = [];
        $subjectsToRetake = [];
        $subjectsToTake = [];

        foreach ($curriculumSubjectsAll as $subject) {
            $grade = $allGrades->get($subject->subject_code);

            if ($grade && $grade->grade_status === 'Passed') {
                $creditedSubjects[] = [$subject, $grade];
            } elseif ($grade && $grade->grade_status === 'Failed') {
                $subjectsToRetake[] = [$subject, $grade];
            } else {
                $subjectsToTake[] = $subject;
            }
        }
        
        $availableSubjects = Subject::whereIn('subject_code', function ($query) use ($student) {
            $query->select('subject_code')
                  ->from('curriculum_structure')
                  ->where('course_code', $student->course_code)
                  ->where('year_level', $student->year_level);
        })->orderBy('semester')->orderBy('subject_code')->get(['subject_code', 'subject_name', 'total_units']);

        $currentSemesterUnits = Grade::where('student_id', $student->id)
            ->where('school_year', $defaultSchoolYear)
            ->where('semester', $defaultSemester)
            ->sum('units_earned');

        $prerequisiteService = new PrerequisiteService();
        $subjectAvailability = $prerequisiteService->getAvailableSubjects($student);

        $courseSubjects = Subject::where('course_code', $student->course_code)
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('subject_code')
            ->get();

        $allSubjectsDropdown = Subject::orderBy('subject_code')->get();

        $gradeEquivalents = [];
        foreach ($student->grades as $grade) {
            $gradeEquivalents[$grade->subject_code] = $this->convertNumericGrade($grade->grade);
        }

        $gpaNumeric = $this->convertNumericGrade($student->cumulative_gpa);

        $from = $request->query('from', 'students');

        return view('admin.students.show', compact(
            'student',
            'displaySubjects',
            'defaultSchoolYear',
            'defaultSemester',
            'creditedSubjects',
            'subjectsToRetake',
            'subjectsToTake',
            'availableSubjects',
            'currentSemesterUnits',
            'subjectAvailability',
            'courseSubjects',
            'allSubjectsDropdown',
            'gradeEquivalents',
            'gpaNumeric',
            'from'
        ));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit($id, Request $request)
    {
        $student = Student::findOrFail($id);
        $courses = Course::all();
        $from = $request->query('from', 'students');
        
        return view('admin.students.edit', compact('student', 'courses', 'from'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $from = $request->input('from', 'students');

        $validated = $request->validate([
            'firstname'   => 'required|string|max:50',
            'middlename'  => 'nullable|string|max:50',
            'lastname'    => 'required|string|max:50',
            'email'       => 'required|email|unique:students,email,' . $id,
            'course_code' => 'required|string|max:20|exists:courses,course_code',
            'year_level'  => 'required|integer|min:1|max:4',
            'semester'    => 'required|integer|min:1|max:3',
            'academic_year' => 'required|string|max:9',
            'academic_status'    => 'required|string',
            'enrollment_status'  => 'required|string',
            'is_graduating' => 'nullable|boolean',
            'max_units_allowed' => 'nullable|integer|min:20|max:40',
        ]);

        $academicYear = $validated['academic_year'];
        $existingYear = \App\Models\AcademicYear::where('school_year', $academicYear)->first();
        
        if (!$existingYear) {
            \App\Models\AcademicYear::create([
                'school_year' => $academicYear,
                'semester' => 1,
                'year_level' => 1,
                'is_current' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $fullName = trim($validated['firstname'] . ' ' . ($validated['middlename'] ?? '') . ' ' . $validated['lastname']);
        $fullName = preg_replace('/\s+/', ' ', $fullName);
        $validated['full_name'] = $fullName;

        if (isset($validated['is_graduating']) && $validated['is_graduating']) {
            $validated['max_units_allowed'] = $validated['max_units_allowed'] ?? 30;
        } else {
            $validated['max_units_allowed'] = 20;
        }

        if ($validated['enrollment_status'] === 'Enrolled') {
            $enrollmentService = new EnrollmentStatusService();

            $student->course_code = $validated['course_code'];
            $student->year_level = $validated['year_level'];
            $student->semester = $validated['semester'];
            $student->academic_year = $validated['academic_year'];

            $validated['academic_status'] = $enrollmentService->determineAcademicStatus($student);
        }

        $student->update($validated);

        return redirect()->route('admin.students.show', ['id' => $student->id, 'from' => $from])
            ->with('success', 'Student updated successfully.');
    }

    /**
     * Add a subject to a student with prerequisite checking
     */
    public function addSubject(Request $request, $id)
    {
        $request->validate([
            'school_year' => 'required|string',
            'semester' => 'required|in:1,2',
            'subject_code' => 'required|exists:subjects,subject_code',
            'grade' => 'nullable|numeric|min:0|max:100',
            'numeric_grade' => 'nullable|numeric|min:1|max:5'
        ]);
        
        $student = Student::findOrFail($id);
        $from = $request->input('from', 'students');
        
        $prerequisiteService = new PrerequisiteService();
        $prereqCheck = $prerequisiteService->checkPrerequisites($student, $request->subject_code);
        
        if (!$prereqCheck['eligible']) {
            return back()->with('error', $prereqCheck['message']);
        }
        
        $existingGrade = Grade::where('student_id', $id)
            ->where('subject_code', $request->subject_code)
            ->where('school_year', $request->school_year)
            ->where('semester', $request->semester)
            ->first();
        
        if ($existingGrade) {
            return back()->with('error', 'Subject already added for this student in the selected school year and semester.');
        }
        
        $subject = Subject::where('subject_code', $request->subject_code)->first();
        
        $currentUnits = Grade::where('student_id', $id)
            ->where('school_year', $request->school_year)
            ->where('semester', $request->semester)
            ->sum('units_earned');
        
        $newTotal = $currentUnits + $subject->total_units;
        $maxUnits = $student->max_units_allowed ?? 20;
        
        if ($newTotal > $maxUnits && !$student->is_graduating) {
            return back()->with('error', "Cannot add subject. Total would be {$newTotal} units, exceeding the maximum allowed {$maxUnits} units. Overload is only allowed for graduating students.");
        }
        
        DB::beginTransaction();
        
        try {
            $gradeValue = $request->grade;
            $gradeStatus = 'Enrolled';
            
            if ($gradeValue) {
                $gradeStatus = $gradeValue >= 75 ? 'Passed' : 'Failed';
            } elseif ($request->numeric_grade) {
                $gradeValue = $this->convertPercentageFromNumeric($request->numeric_grade);
                $gradeStatus = $gradeValue >= 75 ? 'Passed' : 'Failed';
            }
            
            Grade::create([
                'student_id' => $id,
                'subject_code' => $request->subject_code,
                'school_year' => $request->school_year,
                'semester' => $request->semester,
                'year_level' => $student->year_level,
                'grade' => $gradeValue,
                'grade_status' => $gradeStatus,
                'units_earned' => $subject->total_units,
                'graded_by' => Auth::guard('admin')->id()
            ]);
            
            $student->total_units_enrolled += $subject->total_units;
            $student->save();
            
            DB::commit();
            
            $message = "Subject {$request->subject_code} added successfully.";
            if (!empty($prereqCheck['missing'])) {
                $message .= " Note: Some recommended prerequisites may be missing.";
            }
            if ($newTotal > $maxUnits) {
                $message .= " Note: Student now has {$newTotal} units (overload mode).";
                
                if ($from === 'alumni') {
                    return redirect()->route('admin.students.alumni')->with('warning', $message);
                }
                return redirect()->route('admin.students.show', ['id' => $id, 'from' => $from])->with('warning', $message);
            }
            
            return redirect()->route('admin.students.show', ['id' => $id, 'from' => $from])
                ->with('success', $message);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to add subject: ' . $e->getMessage());
            return back()->with('error', 'Failed to add subject: ' . $e->getMessage());
        }
    }

    /**
     * Convert percentage grade to numeric grade (1.0‑5.0 scale)
     */
    private function convertNumericGrade($percentage)
    {
        if ($percentage === null) return null;
        if ($percentage >= 97) return 1.0;
        if ($percentage >= 94) return 1.25;
        if ($percentage >= 91) return 1.5;
        if ($percentage >= 88) return 1.75;
        if ($percentage >= 85) return 2.0;
        if ($percentage >= 82) return 2.25;
        if ($percentage >= 79) return 2.5;
        if ($percentage >= 76) return 2.75;
        if ($percentage >= 75) return 3.0;
        return 5.0;
    }

    /**
     * Convert numeric grade to percentage (for transferees)
     */
    private function convertPercentageFromNumeric($numeric)
    {
        $map = [
            1.0 => 96,
            1.25 => 94,
            1.5 => 92,
            1.75 => 89,
            2.0 => 87,
            2.25 => 84,
            2.5 => 82,
            2.75 => 79,
            3.0 => 75,
            5.0 => 74
        ];
        
        return $map[round($numeric, 2)] ?? null;
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy($id, Request $request = null)
    {
        try {
            $student = Student::findOrFail($id);
            
            if ($request) {
                $from = $request->input('from', 'students');
            } else {
                $from = request()->input('from', 'students');
            }
            
            $studentId = $student->id;
            
            DB::beginTransaction();
            
            $evaluationIds = Evaluation::where('student_id', $studentId)->pluck('id');
            if ($evaluationIds->isNotEmpty()) {
                EvaluationResult::whereIn('evaluation_id', $evaluationIds)->delete();
            }
            
            Evaluation::where('student_id', $studentId)->delete();
            Grade::where('student_id', $studentId)->delete();
            DB::table('evaluation_logs')->where('student_id', $studentId)->delete();
            DB::table('notifications')->where('user_id', $studentId)->delete();
            
            $student->delete();
            
            DB::commit();
            
            Log::info('Student deleted successfully', [
                'student_id' => $studentId,
                'student_no' => $student->student_no,
                'full_name' => $student->full_name,
                'deleted_by' => Auth::guard('admin')->id(),
                'deleted_at' => now()
            ]);
            
            if ($from === 'alumni') {
                return redirect()->route('admin.students.alumni')
                    ->with('success', 'Student "' . $student->full_name . '" has been deleted successfully.');
            }
            
            return redirect()->route('admin.students.index')
                ->with('success', 'Student "' . $student->full_name . '" has been deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to delete student: ' . $e->getMessage(), [
                'student_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->with('error', 'Failed to delete student. Error: ' . $e->getMessage());
        }
    }

    // ==================== BULK METHODS ====================

    /**
     * Show the form for bulk editing selected students.
     */
    public function bulkEdit(Request $request)
    {
        $ids = $request->query('selected_students');
        if (!$ids) {
            return redirect()->route('admin.students.index')->with('error', 'No students selected.');
        }

        $students = Student::whereIn('id', $ids)->get();
        if ($students->isEmpty()) {
            return redirect()->route('admin.students.index')->with('error', 'No valid students found.');
        }

        $courses = Course::all();
        $academicYears = \App\Models\AcademicYear::orderBy('school_year', 'desc')->get();

        return view('admin.students.bulk_edit', compact('students', 'courses', 'academicYears'));
    }

    /**
     * Update multiple students with common fields.
     */
    public function bulkUpdate(Request $request)
    {
        $validated = $request->validate([
            'student_ids'   => 'required|array',
            'student_ids.*' => 'exists:students,id',
            'course_code'   => 'nullable|string|max:20|exists:courses,course_code',
            'year_level'    => 'nullable|integer|min:1|max:4',
            'semester'      => 'nullable|integer|min:1|max:3',
            'academic_year' => 'nullable|string|regex:/^\d{4}-\d{4}$/',
            'academic_status'    => 'nullable|string|in:Regular,Irregular,Probationary,Graduated,For Dismissal,Dismissed',
            'enrollment_status'  => 'nullable|string|in:Enrolled,Not Enrolled,On Leave,Dropped',
            'is_graduating' => 'nullable|boolean',
        ]);

        if (!empty($validated['academic_year'])) {
            $academicYear = $validated['academic_year'];
            $existingYear = \App\Models\AcademicYear::where('school_year', $academicYear)->first();
            
            if (!$existingYear) {
                \App\Models\AcademicYear::create([
                    'school_year' => $academicYear,
                    'semester' => 1,
                    'year_level' => 1,
                    'is_current' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $updateData = array_filter([
            'course_code'      => $validated['course_code'] ?? null,
            'year_level'       => $validated['year_level'] ?? null,
            'semester'         => $validated['semester'] ?? null,
            'academic_year'    => $validated['academic_year'] ?? null,
            'academic_status'  => $validated['academic_status'] ?? null,
            'enrollment_status'=> $validated['enrollment_status'] ?? null,
            'is_graduating'    => $validated['is_graduating'] ?? null,
        ], function ($value) {
            return !is_null($value) && $value !== '';
        });

        if (isset($updateData['is_graduating'])) {
            $updateData['max_units_allowed'] = $updateData['is_graduating'] ? 30 : 20;
        }

        // AUTO-PROCESS INCS FOR STUDENTS BEING DROPPED/DISMISSED
        $isMarkingAsDropped = isset($updateData['enrollment_status']) && $updateData['enrollment_status'] === 'Dropped';
        $isMarkingAsDismissed = isset($updateData['academic_status']) && $updateData['academic_status'] === 'Dismissed';
        
        $totalProcessedInc = 0;
        if ($isMarkingAsDropped || $isMarkingAsDismissed) {
            foreach ($validated['student_ids'] as $studentId) {
                $totalProcessedInc += $this->autoProcessIncOnDrop($studentId);
            }
        }

        if (empty($updateData)) {
            return redirect()->route('admin.students.index')
                ->with('error', 'No changes specified.');
        }

        Student::whereIn('id', $validated['student_ids'])->update($updateData);

        $count = count($validated['student_ids']);
        $message = "{$count} student(s) updated successfully.";
        if ($totalProcessedInc > 0) {
            $message .= " {$totalProcessedInc} INC record(s) were automatically marked as FAILED for dropped/dismissed students.";
        }
        
        return redirect()->route('admin.students.index')
            ->with('success', $message);
    }
    
    /**
     * Import students from Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv,txt|max:2048',
        ]);

        try {
            $import = new StudentsImport();
            Excel::import($import, $request->file('file'));

            $inserted = $import->getInsertedCount();
            $failures = $import->failures();

            if ($failures->isNotEmpty()) {
                $errorMessages = [];
                foreach ($failures as $failure) {
                    $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
                }
                return redirect()->back()
                    ->with('warning', "Import completed with some errors. {$inserted} new student(s) added.")
                    ->with('errors_detail', $errorMessages);
            }

            return redirect()->back()->with('success', "{$inserted} new student(s) imported successfully.");

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }
}