@extends('layouts.admin')

@section('title', 'Add Academic Rule')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Add New Academic Rule</h2>

    <form method="POST" action="{{ route('admin.rules.store') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Code *</label>
                    <input type="text" name="rule_code" value="{{ old('rule_code') }}" placeholder="e.g., RULE-006"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500 @error('rule_code') border-red-500 @enderror" required>
                    @error('rule_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Name *</label>
                    <input type="text" name="rule_name" value="{{ old('rule_name') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Type *</label>
                    <select name="rule_type" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="">Select Type</option>
                        <option value="Progression">Progression</option>
                        <option value="Retention">Retention</option>
                        <option value="Graduation">Graduation</option>
                        <option value="Academic Load">Academic Load</option>
                        <option value="Prerequisite">Prerequisite</option>
                        <option value="Grade Requirement">Grade Requirement</option>
                        <option value="GPA Requirement">GPA Requirement</option>
                        <option value="Curriculum Compliance">Curriculum Compliance</option>
                    </select>
                </div>

                <div class="mb-4">
    <label class="block text-gray-700 text-sm font-bold mb-2">Applicable To *</label>
    <select name="applicable_to" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
        <option value="All Courses">All Courses</option>
        <optgroup label="Specific Course">
            @foreach($courses as $course)
                <option value="{{ $course->course_code }}" {{ old('applicable_to') == $course->course_code ? 'selected' : '' }}>
                    {{ $course->course_code }} - {{ $course->course_name }}
                </option>
            @endforeach
        </optgroup>
    </select>
    <p class="text-gray-500 text-xs mt-1">Select "All Students" for general rules, "All Courses" for all courses, or a specific course</p>
</div>

            <!-- Right Column -->
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Priority *</label>
                    <input type="number" name="priority" value="{{ old('priority', 1) }}" min="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                    <p class="text-gray-500 text-xs mt-1">Lower number = higher priority</p>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Evaluation Action *</label>
                    <select name="evaluation_action" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="ALLOW_PROCEED">ALLOW_PROCEED</option>
                        <option value="CONDITIONAL_PROCEED">CONDITIONAL_PROCEED</option>
                        <option value="DELAY_PROCEED">DELAY_PROCEED</option>
                        <option value="REQUIRE_SUMMER">REQUIRE_SUMMER</option>
                        <option value="ACADEMIC_PROBATION">ACADEMIC_PROBATION</option>
                        <option value="BLOCK_ENROLLMENT">BLOCK_ENROLLMENT</option>
                        <option value="WARNING">WARNING</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                        <span>Active</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>{{ old('description') }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Violation Message *</label>
            <input type="text" name="violation_message" value="{{ old('violation_message') }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Recommendation</label>
            <textarea name="recommendation" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">{{ old('recommendation') }}</textarea>
        </div>

        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('admin.rules.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
                Cancel
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Create Rule
            </button>
        </div>
    </form>
</div>
@endsection