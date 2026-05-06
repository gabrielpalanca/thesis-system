@extends('layouts.admin')

@section('title', 'Edit Academic Rule')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Edit Rule: {{ $rule->rule_code }}</h2>

    <form method="POST" action="{{ route('admin.rules.update', $rule->id) }}">
        @csrf
        @method('PUT')

        <!-- Same form fields as create, pre-filled with $rule -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Code *</label>
                    <input type="text" name="rule_code" value="{{ old('rule_code', $rule->rule_code) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Name *</label>
                    <input type="text" name="rule_name" value="{{ old('rule_name', $rule->rule_name) }}" required
                        class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Rule Type *</label>
                    <select name="rule_type" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="Progression" {{ $rule->rule_type == 'Progression' ? 'selected' : '' }}>Progression</option>
                        <option value="Retention" {{ $rule->rule_type == 'Retention' ? 'selected' : '' }}>Retention</option>
                        <option value="Graduation" {{ $rule->rule_type == 'Graduation' ? 'selected' : '' }}>Graduation</option>
                        <option value="Academic Load" {{ $rule->rule_type == 'Academic Load' ? 'selected' : '' }}>Academic Load</option>
                        <option value="Prerequisite" {{ $rule->rule_type == 'Prerequisite' ? 'selected' : '' }}>Prerequisite</option>
                        <option value="Grade Requirement" {{ $rule->rule_type == 'Grade Requirement' ? 'selected' : '' }}>Grade Requirement</option>
                        <option value="GPA Requirement" {{ $rule->rule_type == 'GPA Requirement' ? 'selected' : '' }}>GPA Requirement</option>
                        <option value="Curriculum Compliance" {{ $rule->rule_type == 'Curriculum Compliance' ? 'selected' : '' }}>Curriculum Compliance</option>
                    </select>
                </div>
                <div class="mb-4">
    <label class="block text-gray-700 text-sm font-bold mb-2">Applicable To *</label>
    <select name="applicable_to" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
        <option value="All Courses" {{ $rule->applicable_to == 'All Courses' ? 'selected' : '' }}>All Courses</option>
        <optgroup label="Specific Course">
            @foreach($courses as $course)
                <option value="{{ $course->course_code }}" {{ $rule->applicable_to == $course->course_code ? 'selected' : '' }}>
                    {{ $course->course_code }} - {{ $course->course_name }}
                </option>
            @endforeach
        </optgroup>
    </select>
    <p class="text-gray-500 text-xs mt-1">Select "All Students" for general rules, "All Courses" for all courses, or a specific course</p>
</div>
            <div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Priority *</label>
                    <input type="number" name="priority" value="{{ old('priority', $rule->priority) }}" min="1"
                           class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Evaluation Action *</label>
                    <select name="evaluation_action" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                        <option value="ALLOW_PROCEED" {{ $rule->evaluation_action == 'ALLOW_PROCEED' ? 'selected' : '' }}>ALLOW_PROCEED</option>
                        <option value="CONDITIONAL_PROCEED" {{ $rule->evaluation_action == 'CONDITIONAL_PROCEED' ? 'selected' : '' }}>CONDITIONAL_PROCEED</option>
                        <option value="DELAY_PROCEED" {{ $rule->evaluation_action == 'DELAY_PROCEED' ? 'selected' : '' }}>DELAY_PROCEED</option>
                        <option value="REQUIRE_SUMMER" {{ $rule->evaluation_action == 'REQUIRE_SUMMER' ? 'selected' : '' }}>REQUIRE_SUMMER</option>
                        <option value="ACADEMIC_PROBATION" {{ $rule->evaluation_action == 'ACADEMIC_PROBATION' ? 'selected' : '' }}>ACADEMIC_PROBATION</option>
                        <option value="BLOCK_ENROLLMENT" {{ $rule->evaluation_action == 'BLOCK_ENROLLMENT' ? 'selected' : '' }}>BLOCK_ENROLLMENT</option>
                        <option value="WARNING" {{ $rule->evaluation_action == 'WARNING' ? 'selected' : '' }}>WARNING</option>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                    <div class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ $rule->is_active ? 'checked' : '' }} class="mr-2">
                        <span>Active</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description *</label>
            <textarea name="description" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>{{ old('description', $rule->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Violation Message *</label>
            @php
                $violationMessage = old('violation_message', $rule->violation_message);
                // If violation_message is an array, convert to string or get first value
                if (is_array($violationMessage)) {
                    $violationMessage = is_string($violationMessage[0] ?? null) ? $violationMessage[0] : json_encode($violationMessage);
                }
                // Ensure it's a string
                if (!is_string($violationMessage)) {
                    $violationMessage = '';
                }
            @endphp
            <input type="text" name="violation_message" value="{{ $violationMessage }}"
                   class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Recommendation</label>
            @php
                $recommendation = old('recommendation', $rule->recommendation);
                if (is_array($recommendation)) {
                    $recommendation = is_string($recommendation[0] ?? null) ? $recommendation[0] : json_encode($recommendation);
                }
                if (!is_string($recommendation)) {
                    $recommendation = '';
                }
            @endphp
            <textarea name="recommendation" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">{{ $recommendation }}</textarea>
        </div>

        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('admin.rules.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
                Cancel
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Update Rule
            </button>
        </div>
    </form>
</div>
@endsection