<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Subject;
use App\Models\CurriculumStructure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Prerequisite;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::orderBy('course_code')->get();
        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        $categories = [
            'Core', 'Professional', 'General Education', 'Physical Education',
            'National Service Training Program', 'Religious Education',
            'Practicum', 'Thesis'
        ];
        return view('admin.courses.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_code' => 'required|string|max:20|unique:courses,course_code',
            'course_name' => 'required|string|max:100',
            'total_units_required' => 'nullable|integer|min:0',
            'duration_years' => 'nullable|integer|min:1|max:6',
            'subjects' => 'nullable|array',
            'subjects.*.subject_code' => 'required|string|max:20',
            'subjects.*.subject_name' => 'required|string|max:255',
            'subjects.*.units' => 'required|numeric|min:0|max:20',
            'subjects.*.category' => 'required|string',
            'subjects.*.passing_grade' => 'required|numeric|min:0|max:100',
            'subjects.*.year_level' => 'required|integer|min:1|max:4',
            'subjects.*.semester' => 'required|integer|min:1|max:3',
        ]);

        // Optional: Check for duplicate subject codes within the same year/semester
        if (!empty($validated['subjects'])) {
            $seen = [];
            foreach ($validated['subjects'] as $subject) {
                $key = $subject['year_level'] . '-' . $subject['semester'] . '-' . $subject['subject_code'];
                if (in_array($key, $seen)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Duplicate subject code "' . $subject['subject_code'] . '" in the same year and semester.');
                }
                $seen[] = $key;
            }
        }

        try {
            DB::beginTransaction();

            $course = Course::create([
                'course_code' => $validated['course_code'],
                'course_name' => $validated['course_name'],
                'total_units_required' => $validated['total_units_required'] ?? 0,
                'duration_years' => $validated['duration_years'] ?? 4,
                'is_active' => true,
            ]);

            if (!empty($validated['subjects'])) {
                $subjectsByYearSem = [];
                foreach ($validated['subjects'] as $subjectData) {
                    $year = $subjectData['year_level'];
                    $sem = $subjectData['semester'];
                    $subjectsByYearSem[$year][$sem][] = $subjectData;
                }

                foreach ($subjectsByYearSem as $year => $semesters) {
                    foreach ($semesters as $sem => $subjects) {
                        $order = 1;
                        foreach ($subjects as $subjectData) {
                            $subject = Subject::firstOrCreate(
                                ['subject_code' => $subjectData['subject_code']],
                                [
                                    'subject_name' => $subjectData['subject_name'],
                                    'category' => $subjectData['category'],
                                    'lecture_units' => $subjectData['units'],
                                    'laboratory_units' => 0,
                                    'total_units' => $subjectData['units'],
                                    'year_level' => $year,
                                    'semester' => $sem,
                                    'course_code' => $course->course_code,
                                    'passing_grade' => $subjectData['passing_grade'],
                                    'is_required' => true,
                                ]
                            );

                            CurriculumStructure::create([
                                'course_code' => $course->course_code,
                                'year_level' => $year,
                                'semester' => $sem,
                                'subject_code' => $subject->subject_code,
                                'sequence_order' => $order++,
                                'is_core_requirement' => true,
                                'min_grade_required' => $subjectData['passing_grade'],
                                'max_attempts_allowed' => 3,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create course: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while saving the course. Please check your input and try again. Error: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $course = Course::findOrFail($id);
        $categories = [
            'Core', 'Professional', 'General Education', 'Physical Education',
            'National Service Training Program', 'Religious Education',
            'Practicum', 'Thesis'
        ];

        $curriculumRecords = CurriculumStructure::with('subject')
            ->where('course_code', $course->course_code)
            ->get();

        $curriculum = [];
        foreach ($curriculumRecords as $item) {
            $year = $item->year_level;
            $sem = $item->semester;
            $curriculum[$year][$sem][] = $item;
        }

        return view('admin.courses.edit', compact('course', 'curriculum', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        $validated = $request->validate([
            'course_code' => 'required|string|max:20|unique:courses,course_code,' . $id,
            'course_name' => 'required|string|max:100',
            'total_units_required' => 'nullable|integer|min:0',
            'duration_years' => 'nullable|integer|min:1|max:6',
            'subjects' => 'nullable|array',
            'subjects.*.subject_code' => 'required|string|max:20',
            'subjects.*.subject_name' => 'required|string|max:255',
            'subjects.*.units' => 'required|numeric|min:0|max:20',
            'subjects.*.category' => 'required|string',
            'subjects.*.passing_grade' => 'required|numeric|min:0|max:100',
            'subjects.*.year_level' => 'required|integer|min:1|max:4',
            'subjects.*.semester' => 'required|integer|min:1|max:3',
        ]);

        // Optional: Check for duplicate subject codes within the same year/semester
        if (!empty($validated['subjects'])) {
            $seen = [];
            foreach ($validated['subjects'] as $subject) {
                $key = $subject['year_level'] . '-' . $subject['semester'] . '-' . $subject['subject_code'];
                if (in_array($key, $seen)) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', 'Duplicate subject code "' . $subject['subject_code'] . '" in the same year and semester.');
                }
                $seen[] = $key;
            }
        }

        try {
            DB::beginTransaction();

            $course->update([
                'course_code' => $validated['course_code'],
                'course_name' => $validated['course_name'],
                'total_units_required' => $validated['total_units_required'] ?? 0,
                'duration_years' => $validated['duration_years'] ?? 4,
            ]);

            // Remove old curriculum
            CurriculumStructure::where('course_code', $course->course_code)->delete();

            if (!empty($validated['subjects'])) {
                $subjectsByYearSem = [];
                foreach ($validated['subjects'] as $subjectData) {
                    $year = $subjectData['year_level'];
                    $sem = $subjectData['semester'];
                    $subjectsByYearSem[$year][$sem][] = $subjectData;
                }

                foreach ($subjectsByYearSem as $year => $semesters) {
                    foreach ($semesters as $sem => $subjects) {
                        $order = 1;
                        foreach ($subjects as $subjectData) {
                            $subject = Subject::firstOrCreate(
                                ['subject_code' => $subjectData['subject_code']],
                                [
                                    'subject_name' => $subjectData['subject_name'],
                                    'category' => $subjectData['category'],
                                    'lecture_units' => $subjectData['units'],
                                    'laboratory_units' => 0,
                                    'total_units' => $subjectData['units'],
                                    'year_level' => $year,
                                    'semester' => $sem,
                                    'course_code' => $course->course_code,
                                    'passing_grade' => $subjectData['passing_grade'],
                                    'is_required' => true,
                                ]
                            );

                            CurriculumStructure::create([
                                'course_code' => $course->course_code,
                                'year_level' => $year,
                                'semester' => $sem,
                                'subject_code' => $subject->subject_code,
                                'sequence_order' => $order++,
                                'is_core_requirement' => true,
                                'min_grade_required' => $subjectData['passing_grade'],
                                'max_attempts_allowed' => 3,
                            ]);
                        }
                    }
                }
            }

            DB::commit();

            return redirect()->route('admin.courses.index')
                ->with('success', 'Course updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to update course: ' . $e->getMessage(), [
                'request' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'An error occurred while updating the course. Please check your input and try again. Error: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return redirect()->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }

    /**
     * Get prerequisites for a specific course (READ-ONLY)
     * Uses curriculum_structure to get subjects for ALL courses
     */
    public function prerequisites($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // Get all subjects from curriculum_structure for this course
        $curriculumSubjects = CurriculumStructure::with('subject')
            ->where('course_code', $course->course_code)
            ->orderBy('year_level')
            ->orderBy('semester')
            ->orderBy('sequence_order')
            ->get();
        
        $prerequisitesData = [];
        
        foreach ($curriculumSubjects as $curriculum) {
            $subject = $curriculum->subject;
            
            // Skip if subject doesn't exist (should not happen)
            if (!$subject) continue;
            
            // Get prerequisites for this subject
            $prerequisites = Prerequisite::where('subject_code', $subject->subject_code)
                ->with('prerequisiteSubject')
                ->get();
            
            if ($prerequisites->count() > 0) {
                // Store the subject with its year/semester from curriculum
                $subject->year_level = $curriculum->year_level;
                $subject->semester = $curriculum->semester;
                
                $prerequisitesData[$subject->subject_code] = [
                    'subject' => $subject,
                    'prerequisites' => $prerequisites
                ];
            }
        }
        
        return response()->json([
            'course' => $course,
            'prerequisites' => $prerequisitesData
        ]);
    }
}