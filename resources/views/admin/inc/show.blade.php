{{-- resources/views/admin/inc/show.blade.php --}}
@extends('layouts.admin')

@section('title', 'INC Details - ' . $grade->student->full_name)

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header with Back Button -->
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.inc.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900">
            <i class="fas fa-arrow-left mr-2"></i>
            Back to INC List
        </a>
    </div>

    <!-- Two Column Layout -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Student Information Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-sm font-medium text-gray-700">Student Information</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Full Name</p>
                        <p class="text-sm font-medium text-gray-900">{{ $grade->student->full_name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Student No.</p>
                            <p class="text-sm text-gray-700">{{ $grade->student->student_no }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Course</p>
                            <p class="text-sm text-gray-700">{{ $grade->student->course_code }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Email</p>
                        <p class="text-sm text-gray-700">{{ $grade->student->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Subject Information Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
                <h3 class="text-sm font-medium text-gray-700">Subject Information</h3>
            </div>
            <div class="p-6">
                <div class="space-y-3">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">Subject Code</p>
                            <p class="text-sm font-medium text-gray-900">{{ $grade->subject_code }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Units</p>
                            <p class="text-sm text-gray-700">{{ $grade->subject->total_units ?? 0 }}</p>
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Subject Name</p>
                        <p class="text-sm text-gray-700">{{ $grade->subject->subject_name ?? '' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-xs text-gray-500">School Year</p>
                            <p class="text-sm text-gray-700">{{ $grade->school_year }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Semester</p>
                            <p class="text-sm text-gray-700">
                                @if($grade->semester == 1) First Semester
                                @elseif($grade->semester == 2) Second Semester
                                @else Summer
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- INC Status Card -->
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">INC Status</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <p class="text-xs text-gray-500">Date Granted</p>
                    <p class="text-sm font-medium text-gray-900">{{ $grade->inc_granted_at ? $grade->inc_granted_at->format('F j, Y') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Deadline</p>
                    <p class="text-sm font-medium {{ $grade->isExpiredInc() ? 'text-red-600' : 'text-gray-900' }}">
                        {{ $grade->inc_deadline ? $grade->inc_deadline->format('F j, Y') : 'No deadline' }}
                        @if(!$grade->inc_completed_at && $grade->inc_deadline)
                            <span class="ml-2 text-xs text-gray-500">({{ $grade->inc_days_remaining }} days left)</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Current Status</p>
                    @if($grade->inc_completed_at)
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                            Completed on {{ $grade->inc_completed_at->format('M d, Y') }}
                        </span>
                    @elseif($grade->isExpiredInc())
                        <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                            Expired
                        </span>
                    @else
                        @php $days = $grade->inc_days_remaining; @endphp
                        @if($days && $days <= 7)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">
                                Critical ({{ $days }} days left)
                            </span>
                        @elseif($days && $days <= 30)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                Expiring Soon ({{ $days }} days left)
                            </span>
                        @elseif($days)
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                Active ({{ $days }} days left)
                            </span>
                        @else
                            <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                                Active
                            </span>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- ===== NEW: Completed INC Details Section ===== -->
    @if($grade->inc_completed_at)
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-green-50 border-b border-green-100">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-600 mr-2"></i>
                <h3 class="text-sm font-medium text-green-800">Completed INC Details</h3>
            </div>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs text-gray-500">Final Grade</p>
                    <p class="text-2xl font-bold {{ $grade->grade_status == 'Passed' ? 'text-green-600' : 'text-red-600' }}">
                        {{ $grade->final_grade }}%
                    </p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Result</p>
                    <span class="inline-flex items-center px-3 py-1 text-sm font-medium rounded-full {{ $grade->grade_status == 'Passed' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $grade->grade_status }}
                    </span>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Completed On</p>
                    <p class="text-sm text-gray-700">{{ $grade->inc_completed_at->format('F j, Y g:i A') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Completed By</p>
                    <p class="text-sm text-gray-700">{{ $grade->incCompletedBy->full_name ?? 'System' }}</p>
                </div>
                @if($grade->inc_remarks)
                <div class="col-span-2">
                    <p class="text-xs text-gray-500">Completion Remarks</p>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded-lg">{{ $grade->inc_remarks }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif
    <!-- ===== END Completed INC Details Section ===== -->

    <!-- Remarks Card (Original INC Remarks) -->
    @if($grade->inc_remarks && !$grade->inc_completed_at)
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">Remarks</h3>
        </div>
        <div class="p-6">
            <p class="text-sm text-gray-700">{{ $grade->inc_remarks }}</p>
        </div>
    </div>
    @endif

    <!-- Blocked Subjects (only show if active) -->
    @if($grade->grade_status === 'Incomplete' && !$grade->inc_completed_at && !empty($blockedSubjects))
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-100">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                <h3 class="text-sm font-medium text-yellow-800">Subjects Blocked by this INC</h3>
            </div>
        </div>
        <div class="p-6">
            <p class="text-xs text-gray-600 mb-3">The following subjects cannot be taken until this INC is completed:</p>
            <div class="bg-yellow-50 rounded-lg p-4">
                <ul class="space-y-2">
                    @foreach($blockedSubjects as $subject)
                    <li class="text-sm text-gray-700">
                        <span class="font-medium">{{ $subject['subject_code'] }}</span> - {{ $subject['subject_name'] }}
                        @if(isset($subject['year_level']) && isset($subject['semester']))
                            <span class="text-xs text-gray-500 ml-2">(Year {{ $subject['year_level'] }}, Sem {{ $subject['semester'] }})</span>
                        @endif
                    </li>
                    @endforeach
                </ul>
            </div>
            @if(count($blockedSubjects) > 0)
            <div class="mt-4 p-3 bg-yellow-100 rounded-lg">
                <p class="text-xs text-yellow-800">
                    <i class="fas fa-info-circle mr-1"></i>
                    Student must complete this INC before enrolling in any of the above subjects.
                </p>
            </div>
            @endif
        </div>
    </div>
    @endif

    <!-- Original Grade (if this is a retake) -->
    @if($grade->originalGrade)
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">Original Grade</h3>
        </div>
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">Subject:</span> {{ $grade->originalGrade->subject_code }} - {{ $grade->originalGrade->subject->subject_name ?? '' }}
                    </p>
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">Grade:</span> {{ $grade->originalGrade->final_grade ?? 'N/A' }} ({{ $grade->originalGrade->grade_status }})
                    </p>
                    <p class="text-sm text-gray-700">
                        <span class="font-medium">School Year:</span> {{ $grade->originalGrade->school_year }}, 
                        <span class="font-medium">Semester:</span> 
                        @if($grade->originalGrade->semester == 1) First
                        @elseif($grade->originalGrade->semester == 2) Second
                        @else Summer
                        @endif
                    </p>
                </div>
                <a href="{{ route('admin.inc.show', $grade->originalGrade->id) }}" class="text-blue-600 hover:text-blue-800 text-sm">
                    <i class="fas fa-eye mr-1"></i> View Original
                </a>
            </div>
        </div>
    </div>
    @endif

    <!-- Retake History (if any) -->
    @if($grade->retakeGrades->isNotEmpty())
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">Retake History</h3>
        </div>
        <div class="p-6">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">School Year</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Grade</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($grade->retakeGrades as $retake)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $retake->school_year }}</td>
                            <td class="px-4 py-2 text-sm text-gray-700">
                                @if($retake->semester == 1) First
                                @elseif($retake->semester == 2) Second
                                @else Summer
                                @endif
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $retake->final_grade ?? 'INC' }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 text-xs font-medium rounded-full
                                    @if($retake->grade_status == 'Passed') bg-green-100 text-green-800
                                    @elseif($retake->grade_status == 'Failed') bg-red-100 text-red-800
                                    @elseif($retake->grade_status == 'Incomplete') bg-yellow-100 text-yellow-800
                                    @else bg-gray-100 text-gray-800
                                    @endif">
                                    {{ $retake->grade_status }}
                                </span>
                            </td>
                            <td class="px-4 py-2 text-sm text-gray-700">{{ $retake->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Audit Trail Card -->
    <div class="mt-6 bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">Audit Trail</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Created At</p>
                    <p class="text-sm text-gray-700">{{ $grade->created_at ? $grade->created_at->format('F j, Y g:i A') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Last Updated</p>
                    <p class="text-sm text-gray-700">{{ $grade->updated_at ? $grade->updated_at->format('F j, Y g:i A') : 'N/A' }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Graded By</p>
                    <p class="text-sm text-gray-700">{{ $grade->gradedBy->full_name ?? 'System' }}</p>
                </div>
                @if($grade->inc_completed_by)
                <div>
                    <p class="text-xs text-gray-500">Completed By</p>
                    <p class="text-sm text-gray-700">{{ $grade->incCompletedBy->full_name ?? 'System' }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Action Buttons (if not completed) -->
    @if(!$grade->inc_completed_at)
    @endif
</div>
@endsection