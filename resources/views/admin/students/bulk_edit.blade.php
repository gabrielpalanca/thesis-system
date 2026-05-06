@extends('layouts.admin')

@section('title', 'Bulk Edit Students')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Bulk Edit Students</h2>
    <p class="mb-4 text-gray-600">Editing {{ $students->count() }} selected student(s). Changes will apply to all selected students.</p>

    <form method="POST" action="{{ route('admin.students.bulk-update') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Course -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Course</label>
                <select name="course_code" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                    <option value="">-- Keep current --</option>
                    @foreach($courses as $course)
                        <option value="{{ $course->course_code }}">{{ $course->course_name }} ({{ $course->course_code }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Year Level -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Year Level</label>
                <select name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                    <option value="">-- Keep current --</option>
                    @for($i=1; $i<=4; $i++)
                        <option value="{{ $i }}">{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <!-- Semester -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Semester</label>
                <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                    <option value="">-- Keep current --</option>
                    <option value="1">First Semester</option>
                    <option value="2">Second Semester</option>
                    <option value="3">Summer</option>
                </select>
            </div>

            <!-- Academic Year - TEXT INPUT -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Academic Year</label>
                <input type="text" name="academic_year" placeholder="e.g., 2026-2027" 
                       class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                <p class="text-xs text-gray-500 mt-1">Format: YYYY-YYYY (leave blank to keep current)</p>
            </div>

            <!-- Academic Status -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Academic Status</label>
                <select name="academic_status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                    <option value="">-- Keep current --</option>
                    <option value="Regular">Regular</option>
                    <option value="Irregular">Irregular</option>
                    <option value="Probationary">Probationary</option>
                    <option value="For Dismissal">For Dismissal</option>
                    <option value="Graduated">Graduated</option>
                    <option value="Dismissed">Dismissed</option>
                </select>
            </div>

            <!-- Enrollment Status -->
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Enrollment Status</label>
                <select name="enrollment_status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                    <option value="">-- Keep current --</option>
                    <option value="Enrolled">Enrolled</option>
                    <option value="Not Enrolled">Not Enrolled</option>
                    <option value="On Leave">On Leave</option>
                    <option value="Dropped">Dropped</option>
                </select>
            </div>
        </div>

        <!-- Hidden inputs for student IDs -->
        @foreach($students as $student)
            <input type="hidden" name="student_ids[]" value="{{ $student->id }}">
        @endforeach

        <div class="flex items-center justify-end gap-4">
            <a href="{{ route('admin.students.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                Cancel
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Update Selected Students
            </button>
        </div>
    </form>
</div>
@endsection