@extends('layouts.admin')

@section('title', 'Evaluation Details')

@section('content')
@php
    $failedSubjects = $evaluation->failed_subjects ? json_decode($evaluation->failed_subjects, true) : [];
    $missingPrereqs = $evaluation->missing_prerequisites ? json_decode($evaluation->missing_prerequisites, true) : [];
    $status = $evaluation->overall_status;
    $badge = match($status) {
        'QUALIFIED_TO_PROCEED' => 'bg-green-100 text-green-800',
        'CONDITIONAL_PROCEED' => 'bg-yellow-100 text-yellow-800',
        'FOR_DISMISSAL' => 'bg-red-100 text-red-800',
        default => 'bg-red-100 text-red-800',
    };
@endphp

<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Evaluation Details</h2>
        <p class="text-gray-600">
            {{ $evaluation->student->full_name }} ({{ $evaluation->student->student_no }}) •
            {{ $evaluation->evaluation_date->format('M d, Y') }}
        </p>
    </div>
    <a href="{{ route('admin.evaluations.history', $evaluation->student->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        <i class="fas fa-arrow-left mr-2"></i> Back to History
    </a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">Proceed Decision</h3>
        <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full {{ $badge }}">
            {{ str_replace('_', ' ', $status) }}
        </span>
        <p class="mt-3 text-gray-700 text-sm">{{ $evaluation->recommendation }}</p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">GPA Summary</h3>
        <p class="text-gray-700 text-sm mb-1">Cumulative GPA: <span class="font-bold">{{ number_format($evaluation->cumulative_gpa, 2) }}</span></p>
        <p class="text-gray-700 text-sm mb-1">Semester GPA: <span class="font-bold">{{ number_format($evaluation->semester_gpa, 2) }}</span></p>
        <p class="text-gray-700 text-sm mt-2 text-xs">
            School Year: {{ $evaluation->evaluated_for_school_year ?? '—' }} •
            Semester: {{ $evaluation->evaluated_for_semester ?? '—' }}
        </p>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-sm font-semibold text-gray-500 mb-2">Units Summary</h3>
        <p class="text-gray-700 text-sm mb-1">Total Units Enrolled: <span class="font-bold">{{ $evaluation->total_units_enrolled }}</span></p>
        <p class="text-gray-700 text-sm mb-1">Units Passed: <span class="font-bold">{{ $evaluation->total_units_passed }}</span></p>
        <p class="text-gray-700 text-sm mb-1">Units Failed: <span class="font-bold text-red-600">{{ $evaluation->total_units_failed }}</span></p>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Subjects To Retake</h3>
        @if(empty($failedSubjects))
            <p class="text-gray-500 text-sm">No failed subjects in this evaluation.</p>
        @else
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Grade</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Units</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($failedSubjects as $item)
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $item['subject_code'] }}</td>
                            <td class="px-3 py-2">{{ $item['subject_name'] }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-red-600">{{ number_format($item['grade'], 2) }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $item['units'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Missing Prerequisites</h3>
        @if(empty($missingPrereqs))
            <p class="text-gray-500 text-sm">No missing prerequisites detected.</p>
        @else
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Subject</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Missing Code</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Prerequisite</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($missingPrereqs as $item)
                        <tr>
                            <td class="px-3 py-2">
                                {{ $item['subject_code'] }} – {{ $item['subject_name'] }}
                            </td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $item['missing_prerequisite'] }}</td>
                            <td class="px-3 py-2">{{ $item['prerequisite_name'] }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Rule Evaluation Breakdown</h3>
    @if($evaluation->results->isEmpty())
        <p class="text-gray-500 text-sm">No rule-level results recorded.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Rule</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Details</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($evaluation->results as $result)
                    @php
                        $ruleStatus = $result->rule_status;
                        $ruleBadge = match($ruleStatus) {
                            'PASSED' => 'bg-green-100 text-green-800',
                            'WARNING' => 'bg-yellow-100 text-yellow-800',
                            default => 'bg-red-100 text-red-800',
                        };
                    @endphp
                    <tr>
                        <td class="px-3 py-2">
                            {{ $result->rule->rule_code ?? '' }} – {{ $result->rule->rule_name ?? '' }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            {{ $result->rule->rule_type ?? '' }}
                        </td>
                        <td class="px-3 py-2 whitespace-nowrap">
                            <span class="px-2 py-1 inline-flex text-xs font-semibold rounded-full {{ $ruleBadge }}">
                                {{ $ruleStatus }}
                            </span>
                        </td>
                        <td class="px-3 py-2">
                            {{ $result->feedback_message }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
