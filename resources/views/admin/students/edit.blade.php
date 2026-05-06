@extends('layouts.admin')

@section('title', 'Edit Student - ' . $student->full_name)

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Edit Student: {{ $student->full_name }}</h2>

    <form method="POST" action="{{ route('admin.students.update', $student->id) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Student Number</label>
                    <input type="text" value="{{ $student->student_no }}" class="w-full px-3 py-2 border border-gray-300 rounded bg-gray-100" readonly disabled>
                    <p class="text-gray-500 text-xs mt-1">Student number cannot be changed. Format: XX-XXXX (e.g., 26-0005)</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">First Name *</label>
                    <input type="text" name="firstname" value="{{ old('firstname', $student->firstname) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500 @error('firstname') border-red-500 @enderror" 
                           required>
                    @error('firstname')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Middle Name</label>
                    <input type="text" name="middlename" value="{{ old('middlename', $student->middlename) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Last Name *</label>
                    <input type="text" name="lastname" value="{{ old('lastname', $student->lastname) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500 @error('lastname') border-red-500 @enderror" 
                           required>
                    @error('lastname')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email *</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500 @error('email') border-red-500 @enderror" 
                           required>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Course *</label>
                    <select name="course_code" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->course_code }}" {{ old('course_code', $student->course_code) == $course->course_code ? 'selected' : '' }}>
                                {{ $course->course_name }} ({{ $course->course_code }})
                            </option>
                        @endforeach
                    </select>
                    @error('course_code')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Year Level *</label>
                    <select name="year_level" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="">Select Year</option>
                        @for($i=1; $i<=4; $i++)
                            <option value="{{ $i }}" {{ old('year_level', $student->year_level) == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                    @error('year_level')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Semester *</label>
                    <select name="semester" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="">Select Semester</option>
                        <option value="1" {{ old('semester', $student->semester) == 1 ? 'selected' : '' }}>First Semester</option>
                        <option value="2" {{ old('semester', $student->semester) == 2 ? 'selected' : '' }}>Second Semester</option>
                        <option value="3" {{ old('semester', $student->semester) == 3 ? 'selected' : '' }}>Summer</option>
                    </select>
                    @error('semester')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Academic Year - TEXT INPUT (not dropdown) -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Academic Year *</label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $student->academic_year) }}" 
                           placeholder="e.g., 2023-2024"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500 @error('academic_year') border-red-500 @enderror" 
                           required>
                    @error('academic_year')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Academic Status</label>
                    <select name="academic_status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                        <option value="Regular" {{ old('academic_status', $student->academic_status) == 'Regular' ? 'selected' : '' }}>Regular</option>
                        <option value="Irregular" {{ old('academic_status', $student->academic_status) == 'Irregular' ? 'selected' : '' }}>Irregular</option>
                        <option value="Probationary" {{ old('academic_status', $student->academic_status) == 'Probationary' ? 'selected' : '' }}>Probationary</option>
                        <option value="For Dismissal" {{ old('academic_status', $student->academic_status) == 'For Dismissal' ? 'selected' : '' }}>For Dismissal</option>
                        <option value="Graduated" {{ old('academic_status', $student->academic_status) == 'Graduated' ? 'selected' : '' }}>Graduated</option>
                        <option value="Dismissed" {{ old('academic_status', $student->academic_status) == 'Dismissed' ? 'selected' : '' }}>Dismissed</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Enrollment Status</label>
                    <select name="enrollment_status" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                        <option value="Enrolled" {{ old('enrollment_status', $student->enrollment_status) == 'Enrolled' ? 'selected' : '' }}>Enrolled</option>
                        <option value="Not Enrolled" {{ old('enrollment_status', $student->enrollment_status) == 'Not Enrolled' ? 'selected' : '' }}>Not Enrolled</option>
                        <option value="On Leave" {{ old('enrollment_status', $student->enrollment_status) == 'On Leave' ? 'selected' : '' }}>On Leave</option>
                        <option value="Dropped" {{ old('enrollment_status', $student->enrollment_status) == 'Dropped' ? 'selected' : '' }}>Dropped</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('admin.students.show', $student->id) }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
                Cancel
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Update Student
            </button>
        </div>
    </form>
</div>
@endsection