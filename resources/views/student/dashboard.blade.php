@extends('layouts.student')

@section('title', 'My Dashboard')

@section('content')
<div class="max-w-7xl mx-auto space-y-4">
    {{-- Welcome Header - Compact --}}
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-xl shadow-md p-4 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Welcome back, {{ $student->firstname }}!</h1>
                <p class="text-blue-100 text-sm mt-1">Your academic overview for {{ $defaultSchoolYear }}, Semester {{ $defaultSemester }}</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-lg">
                <span class="text-xs font-medium">ID: {{ $student->student_no }}</span>
            </div>
        </div>
    </div>

    {{-- Student Information Cards - Compact --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        {{-- Personal Information Card --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700 flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    Personal Information
                </h3>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div>
                        <p class="text-xs text-gray-500">Student No.</p>
                        <p class="font-medium text-gray-900">{{ $student->student_no }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="font-medium text-gray-900 text-xs break-all">{{ $student->email }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Course</p>
                        <p class="font-medium text-gray-900">{{ $student->course_code }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Year Level</p>
                        <p class="font-medium text-gray-900">Year {{ $student->year_level }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Semester</p>
                        <p class="font-medium text-gray-900">Sem {{ $student->semester }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Academic Summary Card --}}
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100">
            <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
                <h3 class="text-sm font-semibold text-gray-700 flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    Academic Summary
                </h3>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-blue-50 rounded-lg p-2">
                        <p class="text-xs text-blue-700 font-medium">GPA</p>
                        <div class="flex items-baseline">
                            <span class="text-lg font-bold text-blue-900">{{ number_format($student->cumulative_gpa, 2) }}</span>
                            @if(isset($gpaNumeric) && $gpaNumeric !== null)
                                <span class="ml-1 text-xs text-blue-600">({{ number_format($gpaNumeric, 2) }})</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="bg-green-50 rounded-lg p-2">
                        <p class="text-xs text-green-700 font-medium">Units Earned</p>
                        <div class="flex items-baseline">
                            <span class="text-lg font-bold text-green-900">{{ $student->total_units_earned }}</span>
                            <span class="ml-1 text-xs text-green-600">units</span>
                        </div>
                    </div>
                    
                    <div class="bg-purple-50 rounded-lg p-2">
                        <p class="text-xs text-purple-700 font-medium">Student Type</p>
                        <div class="mt-0.5">
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] font-semibold rounded-full
                                @if($student->academic_status == 'Regular') bg-green-100 text-green-700
                                @elseif($student->academic_status == 'Irregular') bg-yellow-100 text-yellow-700
                                @elseif($student->academic_status == 'Probationary') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ $student->academic_status }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="bg-orange-50 rounded-lg p-2">
                        <p class="text-xs text-orange-700 font-medium">Enrollment</p>
                        <div class="mt-0.5">
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] font-semibold rounded-full
                                @if($student->enrollment_status == 'Enrolled') bg-green-100 text-green-700
                                @elseif($student->enrollment_status == 'Not Enrolled') bg-gray-100 text-gray-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ $student->enrollment_status }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grades Table - READ ONLY (No Form, No Save Button) -->
<div class="bg-white rounded-xl shadow-sm p-4 mt-4">
    <h3 class="text-base font-semibold mb-3">Grades ({{ $defaultSchoolYear }}, Sem {{ $defaultSemester }})</h3>
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Code</th>
                    <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Subject Name</th>
                    <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Units</th>
                    <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Grade (%)</th>
                    <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Numeric</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($displaySubjects as $i => $subject)
                @php
                    $existingGrade = $student->grades->where('subject_code', $subject->subject_code)->first();
                @endphp
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 text-xs">
                        {{ $subject->subject_code }}
                    </td>
                    <td class="px-3 py-2 text-xs">{{ $subject->subject_name }}</td>
                    <td class="px-3 py-2 text-xs">{{ $subject->total_units }}</td>
                    <td class="px-3 py-2 text-xs">
                        @if($existingGrade && $existingGrade->grade)
                            <span class="font-medium {{ $existingGrade->grade >= 75 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($existingGrade->grade, 2) }}
                            </span>
                        @else
                            <span class="text-gray-400">Not yet graded</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 text-xs">
                        @if(isset($gradeEquivalents[$subject->subject_code]))
                            <span class="font-medium">{{ number_format($gradeEquivalents[$subject->subject_code], 2) }}</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3 text-sm text-gray-500 border-t border-gray-100 pt-3">
        <i class="fas fa-info-circle mr-1"></i> Grades are for viewing only. For any corrections, please contact your instructor.
    </div>
</div>

{{-- Evaluation History Section - Compact --}}
@if(isset($evaluations) && $evaluations->count())
<div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-100 mt-4">
    <div class="bg-gray-50 px-4 py-2 border-b border-gray-100">
        <h3 class="text-sm font-semibold text-gray-700 flex items-center">
            <svg class="w-4 h-4 mr-1.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            Evaluation History
        </h3>
    </div>
    <div class="p-3">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Date</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-3 py-2 text-left text-[10px] font-medium text-gray-500 uppercase">Remarks</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($evaluations as $eval)
                    @php
                        $failingCount = 0;
                        
                        if (!empty($eval->failed_subjects)) {
                            $failedSubjects = json_decode($eval->failed_subjects, true);
                            $failingCount = is_array($failedSubjects) ? count($failedSubjects) : 0;
                        }
                        
                        $statusDisplay = str_replace('_', ' ', $eval->overall_status);
                        $statusDisplay = ucwords(strtolower($statusDisplay));
                        
                        $remarks = $eval->remarks;
                        if ($failingCount > 0) {
                            $remarks = $failingCount . ' subject(s) failing';
                        } elseif ($remarks == 'Student may proceed conditionally. Must retake failed subjects and complete missing prerequisites.') {
                            $remarks = 'Conditional - action required';
                        } elseif (empty($remarks)) {
                            $remarks = 'No issues';
                        }
                        
                        $studentType = 'Regular';
                        if ($failingCount > 0 || $eval->overall_status == 'CONDITIONAL_PROCEED' || $eval->overall_status == 'ACADEMIC_PROBATION') {
                            $studentType = 'Irregular';
                        }
                        
                        $statusColor = 'gray';
                        $statusBg = 'bg-gray-100';
                        
                        if ($eval->overall_status == 'QUALIFIED_TO_PROCEED') {
                            $statusColor = 'green';
                            $statusBg = 'bg-green-100';
                        } elseif ($eval->overall_status == 'CONDITIONAL_PROCEED') {
                            $statusColor = 'yellow';
                            $statusBg = 'bg-yellow-100';
                        } elseif ($eval->overall_status == 'ACADEMIC_PROBATION') {
                            $statusColor = 'orange';
                            $statusBg = 'bg-orange-100';
                        } elseif ($eval->overall_status == 'FOR_GRADUATION') {
                            $statusColor = 'blue';
                            $statusBg = 'bg-blue-100';
                        } elseif ($eval->overall_status == 'NOT_QUALIFIED' || $eval->overall_status == 'FOR_DISMISSAL') {
                            $statusColor = 'red';
                            $statusBg = 'bg-red-100';
                        }
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-600">
                            {{ \Carbon\Carbon::parse($eval->evaluation_date)->format('M d, Y') }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="px-1.5 py-0.5 text-[10px] font-medium rounded-full
                                @if($studentType == 'Regular') bg-green-100 text-green-700
                                @else bg-yellow-100 text-yellow-700 @endif">
                                {{ $studentType }}
                            </span>
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="px-1.5 py-0.5 text-[10px] font-medium rounded-full {{ $statusBg }} text-{{ $statusColor }}-700">
                                {{ $statusDisplay }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-xs">
                            @if($failingCount > 0)
                                <span class="text-red-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ $failingCount }} failing
                                </span>
                            @elseif($eval->overall_status == 'QUALIFIED_TO_PROCEED')
                                <span class="text-green-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    All passed
                                </span>
                            @elseif($eval->overall_status == 'FOR_GRADUATION')
                                <span class="text-blue-600 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                    </svg>
                                    Ready to graduate
                                </span>
                            @else
                                <span class="text-gray-500 text-xs">{{ $remarks }}</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif
@endsection