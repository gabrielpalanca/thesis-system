@extends('layouts.admin')

@section('title', 'Add New Student')

@section('content')
<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <p class="text-sm text-gray-500 mt-1">Fill in the student information below. All fields are required.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <form method="POST" action="{{ route('admin.students.store') }}">
            @csrf
            
            <!-- Progress Bar (visual indicator) -->
            <div class="h-1 bg-gray-100">
                <div class="h-1 bg-red-600 w-0 transition-all duration-300" id="formProgress"></div>
            </div>
            
            <div class="p-6">
                <!-- Section: Personal Information -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                            <i class="fas fa-user text-red-600 text-sm"></i>
                        </div>
                        <h2 class="text-base font-semibold text-gray-800">Personal Information</h2>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Step 1 of 2</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Student Number -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Student Number <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-id-card text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="student_no" id="student_no" value="{{ old('student_no') }}" 
                                       pattern="[0-9]{2}-[0-9]{5}" title="Format: XX-XXXXX (e.g., 26-00005)"
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('student_no') border-red-500 bg-red-50/50 @enderror" 
                                       placeholder="e.g., 26-00005"
                                       required>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle text-gray-400"></i>
                                Format: XX-XXXXX (e.g., 26-00005)
                            </p>
                            @error('student_no')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- First Name -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                First Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-circle text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="firstname" id="firstname" value="{{ old('firstname') }}" 
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('firstname') border-red-500 bg-red-50/50 @enderror" 
                                       placeholder="Enter first name"
                                       required>
                            </div>
                            @error('firstname')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Middle Name -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">Middle Name</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-circle text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="middlename" id="middlename" value="{{ old('middlename') }}" 
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors" 
                                       placeholder="Enter middle name (optional)">
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Last Name <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-user-circle text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="lastname" id="lastname" value="{{ old('lastname') }}" 
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('lastname') border-red-500 bg-red-50/50 @enderror" 
                                       placeholder="Enter last name"
                                       required>
                            </div>
                            @error('lastname')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                </div>
                                <input type="email" name="email" value="{{ old('email') }}" 
                                       pattern=".+@shc\.edu\.ph$" title="Only @shc.edu.ph email addresses are allowed"
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('email') border-red-500 bg-red-50/50 @enderror" 
                                       placeholder="name@shc.edu.ph"
                                       required>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle text-gray-400"></i>
                                Must end with @shc.edu.ph
                            </p>
                            @error('email')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Password <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                                </div>
                                <input type="password" name="password" 
                                       class="w-full pl-10 pr-10 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('password') border-red-500 bg-red-50/50 @enderror" 
                                       placeholder="Enter password"
                                       required>
                                <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center toggle-password">
                                    <i class="fas fa-eye text-gray-400 hover:text-gray-600 text-sm"></i>
                                </button>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle text-gray-400"></i>
                                Minimum 6 characters
                            </p>
                            @error('password')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Hint for name fields - spans full width -->
                        <div class="space-y-1.5 md:col-span-2">
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle text-gray-400"></i>
                                Name fields accept letters, spaces, hyphens, and apostrophes
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Section: Academic Information -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-red-600 text-sm"></i>
                        </div>
                        <h2 class="text-base font-semibold text-gray-800">Academic Information</h2>
                        <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded-full">Step 2 of 2</span>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Course -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Course <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-book-open text-gray-400 text-sm"></i>
                                </div>
                                <select name="course_code" class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors appearance-none bg-white" required>
                                    <option value="">-- Select Course --</option>
                                    @foreach($courses as $course)
                                        <option value="{{ $course->course_code }}" {{ old('course_code') == $course->course_code ? 'selected' : '' }}>
                                            {{ $course->course_name }} ({{ $course->course_code }})
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            @error('course_code')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Year Level -->
<div class="space-y-1.5">
    <label class="block text-sm font-medium text-gray-700">
        Year Level <span class="text-red-500">*</span>
    </label>
    <div class="relative">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
            <i class="fas fa-layer-group text-gray-400 text-sm"></i>
        </div>

        <select name="year_level" class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors appearance-none bg-white" required>
            <option value="">Select Year</option>

            @for($i=1; $i<=4; $i++)
                @php
                    $suffix = match($i) {
                        1 => 'st',
                        2 => 'nd',
                        3 => 'rd',
                        default => 'th',
                    };
                @endphp

                <option value="{{ $i }}" {{ old('year_level') == $i ? 'selected' : '' }}>
                    {{ $i . $suffix }} Year
                </option>
            @endfor

        </select>

        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
            <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
        </div>
    </div>

    @error('year_level')
        <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
            <i class="fas fa-exclamation-circle"></i>
            {{ $message }}
        </p>
    @enderror
</div>

                        <!-- Semester -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Semester <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar-alt text-gray-400 text-sm"></i>
                                </div>
                                <select name="semester" class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors appearance-none bg-white" required>
                                    <option value="">Select Semester</option>
                                    <option value="1" {{ old('semester') == 1 ? 'selected' : '' }}>First Semester</option>
                                    <option value="2" {{ old('semester') == 2 ? 'selected' : '' }}>Second Semester</option>
                                    <option value="3" {{ old('semester') == 3 ? 'selected' : '' }}>Summer</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                                </div>
                            </div>
                            @error('semester')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Academic Year - TEXT INPUT (not dropdown) -->
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-gray-700">
                                Academic Year <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-calendar text-gray-400 text-sm"></i>
                                </div>
                                <input type="text" name="academic_year" id="academic_year" value="{{ old('academic_year') }}" 
                                       placeholder="e.g., 2023-2024"
                                       pattern="\d{4}-\d{4}" title="Format: YYYY-YYYY (e.g., 2023-2024)"
                                       class="w-full pl-10 pr-3 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-1 focus:ring-red-500 transition-colors @error('academic_year') border-red-500 bg-red-50/50 @enderror" 
                                       required>
                            </div>
                            <p class="text-xs text-gray-500 flex items-center gap-1">
                                <i class="fas fa-info-circle text-gray-400"></i>
                                Format: YYYY-YYYY (e.g., 2023-2024)
                            </p>
                            @error('academic_year')
                                <p class="text-xs text-red-600 flex items-center gap-1 mt-1">
                                    <i class="fas fa-exclamation-circle"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a href="{{ route('admin.students.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors flex items-center gap-2">
                        <i class="fas fa-save text-xs"></i>
                        Save Student
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Quick Tips Card -->
    <div class="mt-4 bg-blue-50 rounded-lg border border-blue-100 p-3">
        <div class="flex items-start gap-3">
            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-lightbulb text-blue-600 text-xs"></i>
            </div>
            <div>
                <h3 class="text-xs font-semibold text-blue-800">Quick Tips</h3>
                <p class="text-xs text-blue-700 mt-0.5">
                    Student number format: XX-XXXXx (e.g., 26-00005). 
                    Email must be the official school email (@shc.edu.ph). 
                    Password will be used by the student to log in.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    // Form Progress Indicator
    function updateFormProgress() {
        const requiredFields = document.querySelectorAll('input[required], select[required]');
        const filledFields = Array.from(requiredFields).filter(field => field.value.trim() !== '');
        const progress = (filledFields.length / requiredFields.length) * 100;
        document.getElementById('formProgress').style.width = progress + '%';
    }

    // Add event listeners to all required fields
    document.querySelectorAll('input[required], select[required]').forEach(field => {
        field.addEventListener('input', updateFormProgress);
        field.addEventListener('change', updateFormProgress);
    });

    // Initial progress
    updateFormProgress();

    // Filter Student Number: only digits and hyphen, enforce XX-XXXX format
    document.getElementById('student_no').addEventListener('input', function (e) {
        let value = this.value.replace(/[^0-9-]/g, '');
        // Auto-format as user types
        let cleaned = value.replace(/[^0-9]/g, '');
        if (cleaned.length >= 2) {
            let formatted = cleaned.substring(0, 2) + '-' + cleaned.substring(2, 6);
            if (formatted !== this.value) {
                this.value = formatted;
            }
        } else {
            this.value = cleaned;
        }
    });

    // Filter Academic Year: only digits and hyphen
    document.getElementById('academic_year').addEventListener('input', function (e) {
        this.value = this.value.replace(/[^0-9-]/g, '');
    });

    // Filter name fields: allow letters, spaces, hyphens, apostrophes
    const nameFields = ['firstname', 'middlename', 'lastname'];
    nameFields.forEach(id => {
        const field = document.getElementById(id);
        if (field) {
            field.addEventListener('input', function (e) {
                this.value = this.value.replace(/[^a-zA-Z\s\-']/g, '');
            });
        }
    });

    // Toggle password visibility
    document.querySelectorAll('.toggle-password').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Auto-format academic year as user types
    document.getElementById('academic_year').addEventListener('input', function(e) {
        let value = this.value.replace(/[^0-9]/g, '');
        if (value.length >= 4) {
            this.value = value.substring(0, 4) + '-' + value.substring(4, 8);
        }
    });
</script>

<style>
    /* Smooth transitions */
    input, select, button {
        transition: all 0.2s ease;
    }
    
    /* Custom focus styles */
    input:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
    }
    
    /* Progress bar animation */
    #formProgress {
        transition: width 0.3s ease;
    }
</style>
@endsection