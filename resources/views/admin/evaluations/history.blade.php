@extends('layouts.admin')

@section('title', 'Evaluation History - ' . $student->full_name)

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Evaluation History</h2>
        <p class="text-gray-600">{{ $student->full_name }} ({{ $student->student_no }})</p>
    </div>
    <a href="{{ route('admin.students.show', $student->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
        <i class="fas fa-arrow-left mr-2"></i> Back to Student
    </a>
</div>

@if($evaluations->isEmpty())
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-clipboard-list text-gray-400 text-5xl mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-700 mb-2">No Evaluations Found</h3>
        <p class="text-gray-500 mb-6">This student has not been evaluated yet.</p>
        <form action="{{ route('admin.evaluate', $student->id) }}" method="POST" class="inline">
            @csrf
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-cogs mr-2"></i> Evaluate Now
            </button>
        </form>
    </div>
@else
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">School Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sem</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">GPA</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($evaluations as $eval)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $eval->evaluation_date->format('M d, Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $eval->evaluated_for_school_year ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $eval->evaluated_for_semester ?? '—' }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ number_format($eval->cumulative_gpa, 2) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $status = $eval->overall_status;
                            $badge = match($status) {
                                'QUALIFIED_TO_PROCEED' => 'bg-green-100 text-green-800',
                                'CONDITIONAL_PROCEED'  => 'bg-yellow-100 text-yellow-800',
                                default                => 'bg-red-100 text-red-800',
                            };
                        @endphp
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $badge }}">
                            {{ str_replace('_', ' ', $status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="{{ route('admin.evaluations.show', $eval->id) }}" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-eye mr-1"></i> View Details
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection