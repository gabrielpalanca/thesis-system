@extends('layouts.admin')

@section('title', 'Add New Course')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-2xl font-bold mb-6">Add New Course</h2>

    <form method="POST" action="{{ route('admin.courses.store') }}" id="courseForm">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Course Code *</label>
                <input type="text" name="course_code" value="{{ old('course_code') }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                @error('course_code') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Course Name *</label>
                <input type="text" name="course_name" value="{{ old('course_name') }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500" required>
                @error('course_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Total Units Required</label>
                <input type="number" name="total_units_required" value="{{ old('total_units_required', 0) }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Duration (Years)</label>
                <input type="number" name="duration_years" value="{{ old('duration_years', 4) }}" class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-red-500">
            </div>
        </div>

        <h3 class="text-xl font-semibold mb-4">Curriculum</h3>
        <p class="text-gray-600 mb-4">Add subjects for each year and semester. You can add multiple subjects per semester.</p>

        <div id="curriculum-container">
            @for($year = 1; $year <= 3; $year++)
                <div class="year-section mb-8 border p-4 rounded bg-gray-50">
                    <h4 class="text-lg font-bold mb-3">Year {{ $year }}</h4>
                    @for($sem = 1; $sem <= 2; $sem++)
                        <div class="semester-section mb-4 p-3 border-l-4 border-red-400 bg-white">
                            <h5 class="font-semibold mb-2">{{ $sem == 1 ? 'First Semester' : 'Second Semester' }}</h5>
                            <div class="subject-rows" data-year="{{ $year }}" data-sem="{{ $sem }}">
                                <!-- Subject rows will be added here dynamically -->
                            </div>
                            <button type="button" class="add-subject-btn text-blue-600 hover:text-blue-800 text-sm mt-2" data-year="{{ $year }}" data-sem="{{ $sem }}">
                                <i class="fas fa-plus mr-1"></i> Add Subject
                            </button>
                        </div>
                    @endfor
                </div>
            @endfor

            {{-- Summer section (between Year 3 and Year 4) --}}
            <div class="year-section mb-8 border p-4 rounded bg-gray-50">
                <h4 class="text-lg font-bold mb-3">Summer (between 3rd and 4th Year)</h4>
                <div class="semester-section mb-4 p-3 border-l-4 border-red-400 bg-white">
                    <h5 class="font-semibold mb-2">Summer</h5>
                    <div class="subject-rows" data-year="4" data-sem="3">
                        <!-- Subject rows will be added here dynamically -->
                    </div>
                    <button type="button" class="add-subject-btn text-blue-600 hover:text-blue-800 text-sm mt-2" data-year="4" data-sem="3">
                        <i class="fas fa-plus mr-1"></i> Add Subject
                    </button>
                </div>
            </div>

            @for($year = 4; $year <= 4; $year++)
                <div class="year-section mb-8 border p-4 rounded bg-gray-50">
                    <h4 class="text-lg font-bold mb-3">Year {{ $year }}</h4>
                    @for($sem = 1; $sem <= 2; $sem++)
                        <div class="semester-section mb-4 p-3 border-l-4 border-red-400 bg-white">
                            <h5 class="font-semibold mb-2">{{ $sem == 1 ? 'First Semester' : 'Second Semester' }}</h5>
                            <div class="subject-rows" data-year="{{ $year }}" data-sem="{{ $sem }}">
                                <!-- Subject rows will be added here dynamically -->
                            </div>
                            <button type="button" class="add-subject-btn text-blue-600 hover:text-blue-800 text-sm mt-2" data-year="{{ $year }}" data-sem="{{ $sem }}">
                                <i class="fas fa-plus mr-1"></i> Add Subject
                            </button>
                        </div>
                    @endfor
                </div>
            @endfor
        </div>

        <div class="flex items-center justify-end mt-6">
            <a href="{{ route('admin.courses.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded mr-2">
                Cancel
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                Save Course
            </button>
        </div>
    </form>
</div>

<!-- Template for subject row (hidden) -->
<template id="subject-row-template">
    <div class="subject-row flex items-center gap-2 mb-2">
        <input type="text" name="subjects[0][subject_code]" placeholder="Subject Code" class="w-28 px-2 py-1 border border-gray-300 rounded text-sm" required>
        <input type="text" name="subjects[0][subject_name]" placeholder="Subject Name" class="w-40 px-2 py-1 border border-gray-300 rounded text-sm" required>
        <input type="number" name="subjects[0][units]" placeholder="Units" step="0.1" min="0" class="w-20 px-2 py-1 border border-gray-300 rounded text-sm" required>
        <select name="subjects[0][category]" class="w-36 px-2 py-1 border border-gray-300 rounded text-sm" required>
            @foreach($categories as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
            @endforeach
        </select>
        <input type="number" name="subjects[0][passing_grade]" placeholder="Passing Grade" step="0.01" min="0" max="100" class="w-24 px-2 py-1 border border-gray-300 rounded text-sm" required>
        <input type="hidden" name="subjects[0][year_level]" value="">
        <input type="hidden" name="subjects[0][semester]" value="">
        <button type="button" class="remove-subject-btn text-red-600 hover:text-red-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let subjectCounter = 0;

        function createSubjectRow(year, sem) {
            const template = document.getElementById('subject-row-template').content.cloneNode(true);
            const row = template.querySelector('.subject-row');
            const inputs = row.querySelectorAll('input[name^="subjects"], select[name^="subjects"]');
            inputs.forEach(el => {
                const name = el.getAttribute('name');
                if (name) {
                    const newName = name.replace('[0]', '[' + subjectCounter + ']');
                    el.setAttribute('name', newName);
                }
            });
            row.querySelectorAll('input[type="hidden"]').forEach(hidden => {
                if (hidden.name.includes('year_level')) hidden.value = year;
                if (hidden.name.includes('semester')) hidden.value = sem;
            });
            row.querySelector('.remove-subject-btn').addEventListener('click', function() {
                row.remove();
            });
            return row;
        }

        document.querySelectorAll('.add-subject-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const year = this.dataset.year;
                const sem = this.dataset.sem;
                const container = document.querySelector(`.subject-rows[data-year="${year}"][data-sem="${sem}"]`);
                const newRow = createSubjectRow(year, sem);
                container.appendChild(newRow);
                subjectCounter++;
            });
        });
    });
</script>
@endsection