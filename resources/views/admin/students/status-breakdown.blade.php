@extends('layouts.admin')

@section('title', 'Status Breakdown')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-4">Student Status Breakdown</h2>

    <div class="mb-4">
        <h3 class="font-semibold">{{ $student->full_name }} ({{ $student->student_no }})</h3>
        <p class="text-sm text-gray-600">Academic Status: <strong>{{ $breakdown['status'] }}</strong></p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="p-4 border rounded">
            <h4 class="font-semibold mb-2">Details</h4>
            <ul class="text-sm">
                <li>Has failed subjects: <strong>{{ $breakdown['details']['has_failed_subjects'] ? 'Yes' : 'No' }}</strong></li>
                <li>Has missing prerequisites: <strong>{{ $breakdown['details']['has_missing_prerequisites'] ? 'Yes' : 'No' }}</strong></li>
                <li>Has incomplete course load: <strong>{{ $breakdown['details']['has_incomplete_load'] ? 'Yes' : 'No' }}</strong></li>
                <li>On extended program: <strong>{{ $breakdown['details']['on_extended_program'] ? 'Yes' : 'No' }}</strong></li>
                <li>Extended enrollment history: <strong>{{ $breakdown['details']['extended_enrollment'] ? 'Yes' : 'No' }}</strong></li>
            </ul>
        </div>

        <div class="p-4 border rounded">
            <h4 class="font-semibold mb-2">Counts</h4>
            <p class="text-sm">Failed subjects count: <strong>{{ $breakdown['failed_subjects_count'] ?? 0 }}</strong></p>
        </div>
    </div>

    @if($breakdown['details']['has_failed_subjects'])
    <div class="mt-6">
        <h4 class="font-semibold mb-2">Failed Subjects</h4>
        <table class="w-full text-left text-sm border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">Subject Code</th>
                    <th class="p-2">Subject Name</th>
                    <th class="p-2">Grade</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $failed = \App\Models\Grade::where('student_id', $student->id)
                        ->where('grade_status', 'Failed')
                        ->with('subject')
                        ->get();
                @endphp
                @foreach($failed as $g)
                    <tr>
                        <td class="p-2">{{ $g->subject_code }}</td>
                        <td class="p-2">{{ $g->subject->subject_name ?? '-' }}</td>
                        <td class="p-2">{{ $g->final_grade }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('admin.students.show', $student->id) }}" class="inline-block bg-red-600 text-white px-4 py-2 rounded">Back to student</a>
    </div>
</div>
@endsection
