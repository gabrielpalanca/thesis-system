@extends('layouts.admin')

@section('title', 'Student Details - ' . $student->full_name)

@section('content')
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex justify-between items-start mb-4">
        <h2 class="text-2xl font-bold text-gray-800">{{ $student->full_name }}</h2>
        <div class="space-x-2">
            <!-- ===== FIXED: Edit button with correct parameter ===== -->
            <a href="{{ route('admin.students.edit', ['student' => $student->id, 'from' => $from ?? 'students']) }}" 
               class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                <i class="fas fa-edit mr-1"></i> Edit
            </a>
            <!-- ==================================================== -->
            
            <!-- Evaluate form with from parameter -->
            <form action="{{ route('admin.evaluate', $student->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to evaluate this student?');">
                @csrf
                <input type="hidden" name="from" value="{{ $from ?? 'students' }}">
                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded text-sm">
                    <i class="fas fa-cogs mr-1"></i> Evaluate Now
                </button>
            </form>
            
            <!-- History link with from parameter -->
            <a href="{{ route('admin.evaluations.history', ['studentId' => $student->id, 'from' => $from ?? 'students']) }}" 
               class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2 rounded text-sm">
                <i class="fas fa-history mr-1"></i> History
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-lg mb-2">Personal Information</h3>
            <table class="w-full">
                <tr><td class="py-1 text-gray-600 w-32">Student No.</td><td class="font-bold">{{ $student->student_no }}</td></tr>
                <tr><td class="py-1 text-gray-600">Email</td><td class="font-bold">{{ $student->email }}</td></tr>
                <tr><td class="py-1 text-gray-600">Course</td><td class="font-bold">{{ $student->course_code }}</td></tr>
                <tr><td class="py-1 text-gray-600">Year Level</td><td class="font-bold">{{ $student->year_level }}</td></tr>
                <tr><td class="py-1 text-gray-600">Semester</td><td class="font-bold">{{ $student->semester }}</td></tr>
            </table>
        </div>
        <div>
            <h3 class="font-semibold text-lg mb-2">Academic Summary</h3>
            <table class="w-full">
                <tr><td class="py-1 text-gray-600 w-32">GPA</td>
                    <td class="font-bold">
                        {{ number_format($student->cumulative_gpa, 2) }}
                        @if(isset($gpaNumeric) && $gpaNumeric !== null)
                            <span class="text-sm text-gray-600 ml-1">({{ number_format($gpaNumeric, 2) }})</span>
                        @endif
                    </td>
                </tr>
                <tr><td class="py-1 text-gray-600">Units Earned</td><td class="font-bold">{{ $student->total_units_earned }}</td></tr>
                <tr><td class="py-1 text-gray-600">Student Type</td>
                    <td>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold font-bold
                            @if($student->academic_status == 'Regular') bg-green-100 text-green-800
                            @elseif($student->academic_status == 'Irregular') bg-yellow-100 text-yellow-800
                            @elseif($student->academic_status == 'Probationary') bg-orange-100 text-orange-800
                            @elseif($student->academic_status == 'For Dismissal') bg-red-100 text-red-800
                            @elseif($student->academic_status == 'Graduated') bg-purple-100 text-purple-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ $student->academic_status }}
                        </span>
                    </td>
                </tr>
                <tr><td class="py-1 text-gray-600">Enrollment Status</td><td class="font-bold">{{ $student->enrollment_status }}</td></tr>
                @if($student->is_graduating ?? false)
                <tr>
                    <td class="py-1 text-gray-600">Graduating Status</td>
                    <td>
                        <span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                            🎓 Graduating (Overload Allowed)
                        </span>
                    </td>
                </tr>
                @endif
            </table>
        </div>
    </div>
</div>

<!-- Back Button -->
<div class="mb-4">
    @if(isset($from) && $from == 'alumni')
        <a href="{{ route('admin.students.alumni') }}" class="inline-flex items-center text-purple-600 hover:text-purple-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Alumni & Inactive List
        </a>
    @else
        <a href="{{ route('admin.students.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-2"></i> Back to Students List
        </a>
    @endif
</div>

<!-- Grades Form -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h3 class="text-xl font-semibold mb-4">Input Grades</h3>
    <form method="POST" action="{{ route('admin.grades.store', $student->id) }}" onsubmit="return confirm('Save these grades?')">
        @csrf
        <input type="hidden" name="from" value="{{ $from ?? 'students' }}">
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Academic Year</label>
                <input type="hidden" name="school_year" value="{{ $defaultSchoolYear }}">
                <div class="py-2 px-3 bg-gray-100 border border-gray-300 rounded">
                    {{ $defaultSchoolYear }}
                </div>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Semester</label>
                <input type="hidden" name="semester" value="{{ $defaultSemester }}">
                <div class="py-2 px-3 bg-gray-100 border border-gray-300 rounded">
                    @if($defaultSemester == 1) First Semester
                    @elseif($defaultSemester == 2) Second Semester
                    @else Summer
                    @endif
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Units</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Grade (%)</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Numeric Equivalent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($displaySubjects as $subject)
                    @php
                        $existingGrade = $student->grades->where('subject_code', $subject->subject_code)->first();
                    @endphp
                    <tr>
                        <td class="px-6 py-4">{{ $subject->subject_code }}</td>
                        <td class="px-6 py-4">{{ $subject->subject_name }}</td>
                        <td class="px-6 py-4">{{ $subject->total_units }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <input type="text" name="grades[{{ $subject->subject_code }}][value]" 
                                       value="{{ old('grades.' . $subject->subject_code . '.value', $existingGrade->grade ?? '') }}" 
                                       class="grade-input border rounded w-20 px-2 py-1"
                                       data-subject="{{ $subject->subject_code }}"
                                       placeholder="74.00"
                                       {{ $existingGrade && $existingGrade->grade_status == 'Incomplete' ? 'disabled' : '' }}>
                                <label class="flex items-center text-xs">
                                    <input type="checkbox" name="grades[{{ $subject->subject_code }}][is_inc]" 
                                           value="1" class="inc-checkbox mr-1"
                                           data-subject="{{ $subject->subject_code }}"
                                           {{ $existingGrade && $existingGrade->grade_status == 'Incomplete' ? 'checked' : '' }}>
                                    INC
                                </label>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span id="equiv-{{ $subject->subject_code }}" class="text-sm font-medium text-gray-700">
                                @if($existingGrade && $existingGrade->grade_status == 'Incomplete')
                                    INC
                                @elseif(isset($gradeEquivalents[$subject->subject_code]))
                                    {{ number_format($gradeEquivalents[$subject->subject_code], 2) }}
                                @else
                                    -
                                @endif
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                <i class="fas fa-save mr-2"></i> Save Grades
            </button>
        </div>
    </form>

    <!-- Add Subject Button -->
    <div class="mt-4">
        <button type="button" id="addSubjectBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            <i class="fas fa-plus mr-2"></i> Add Subject
        </button>
    </div>

    <!-- SIMPLIFIED Add Subject Form -->
    <div id="addSubjectForm" class="hidden mt-4 p-4 border border-gray-300 rounded bg-gray-50">
        <h4 class="text-lg font-semibold mb-3">
            Add New Subject for {{ $student->full_name }}
            @if($student->is_graduating ?? false)
                <span class="ml-3 px-2 py-1 bg-purple-100 text-purple-800 text-xs rounded-full">Graduating - Overload Allowed</span>
            @endif
        </h4>
        
        {{-- Unit Limit Information --}}
        <div class="mb-4 p-3 rounded-lg {{ ($student->is_graduating ?? false) ? 'bg-purple-50 border border-purple-200' : 'bg-blue-50 border border-blue-200' }}">
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-sm font-semibold">Unit Limit:</span>
                    <span class="ml-2 font-bold">{{ $student->max_units_allowed ?? 20 }} units maximum</span>
                    @if($student->is_graduating ?? false)
                        <span class="ml-2 text-purple-600 text-sm">(Overload permitted)</span>
                    @endif
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-600">Current Units this Semester:</span>
                    <span class="ml-2 font-bold" id="current-units">{{ $currentSemesterUnits ?? 0 }}</span>
                    <span class="text-sm text-gray-600">/</span>
                    <span class="font-bold" id="max-units">{{ $student->max_units_allowed ?? 20 }}</span>
                </div>
            </div>
        </div>
        
        <form method="POST" action="{{ route('admin.students.add-subject', $student->id) }}" id="addSubjectFormElement">
            @csrf
            <input type="hidden" name="from" value="{{ $from ?? 'students' }}">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Subject Selection - ONLY subjects from student's course --}}
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Select Subject <span class="text-red-500">*</span></label>
                    <select name="subject_code" id="subjectSelect" class="w-full px-3 py-2 border border-gray-300 rounded" required>
                        <option value="">-- Select Subject --</option>
                        
                        @php
                            $groupedSubjects = [];
                            foreach ($courseSubjects as $subject) {
                                $groupedSubjects[$subject->year_level][$subject->semester][] = $subject;
                            }
                            ksort($groupedSubjects);
                        @endphp
                        
                        @foreach($groupedSubjects as $yearLevel => $semesters)
                            @foreach($semesters as $semester => $subjects)
                                <optgroup label="Year {{ $yearLevel }} - Semester {{ $semester }}">
                                    @foreach($subjects as $subject)
                                        @php
                                            $existingGrade = $student->grades->where('subject_code', $subject->subject_code)->first();
                                            $isPassed = $existingGrade && $existingGrade->grade_status == 'Passed';
                                            $isEnrolled = $existingGrade && $existingGrade->grade_status == 'Enrolled';
                                            $isDisabled = $isPassed || $isEnrolled;
                                        @endphp
                                        <option value="{{ $subject->subject_code }}" 
                                                data-units="{{ $subject->total_units }}"
                                                data-semester="{{ $subject->semester }}"
                                                data-year="{{ $subject->year_level }}"
                                                {{ $isDisabled ? 'disabled class=text-gray-400' : '' }}>
                                            {{ $subject->subject_code }} – {{ $subject->subject_name }} 
                                            ({{ $subject->total_units }} units)
                                            @if($isPassed)
                                                - Already passed
                                            @elseif($isEnrolled)
                                                - Already enrolled
                                            @endif
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">
                        Showing subjects for {{ $student->course_code }} only. Grayed out subjects are already passed or enrolled.
                    </p>
                </div>
                
                {{-- Academic Year (hidden) --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Academic Year</label>
                    <input type="hidden" name="school_year" value="{{ $defaultSchoolYear }}">
                    <div class="py-2 px-3 bg-gray-100 border border-gray-300 rounded">
                        {{ $defaultSchoolYear }}
                    </div>
                </div>
                
                {{-- Semester (hidden) --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Semester</label>
                    <input type="hidden" name="semester" value="{{ $defaultSemester }}">
                    <div class="py-2 px-3 bg-gray-100 border border-gray-300 rounded">
                        @if($defaultSemester == 1) First Semester
                        @elseif($defaultSemester == 2) Second Semester
                        @else Summer
                        @endif
                    </div>
                </div>
                
                {{-- Unit Display --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Units</label>
                    <div id="selectedUnits" class="py-2 px-3 bg-gray-100 border border-gray-300 rounded">
                        Select a subject
                    </div>
                </div>
                
                {{-- Semester Warning Area --}}
                <div class="md:col-span-2" id="semesterWarning"></div>
                
                {{-- Unit Limit Warning Area --}}
                <div class="md:col-span-2" id="unitWarning"></div>
                
                {{-- Numeric grade field for transferees --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Numeric Grade (if transferee)</label>
                    <input type="number" name="numeric_grade" id="numeric_grade_input" step="0.01" min="1.0" max="5.0"
                           class="w-full px-3 py-2 border border-gray-300 rounded"
                           placeholder="e.g., 1.5">
                </div>
                
                {{-- Percentage grade field --}}
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2">Grade (%)</label>
                    <input type="text" name="grade" id="grade_percentage_input" 
                           class="w-full px-3 py-2 border border-gray-300 rounded"
                           placeholder="Enter grade (74.00 - 99.99)"
                           pattern="\d{0,2}(\.\d{0,2})?" title="Enter a number between 74.00 and 99.99">
                </div>
            </div>
            
            {{-- Subject Preview --}}
            <div id="subjectPreview" class="hidden mt-4 p-3 bg-gray-100 rounded-lg border">
                <!-- Will be filled by JavaScript -->
            </div>
            
            <div class="mt-4 flex justify-end gap-2">
                <button type="button" id="cancelAddSubject" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</button>
                <button type="submit" id="submitSubjectBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded" disabled>
                    Add Subject
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Three-column progress tables -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Credited / Completed Subjects -->
    <div class="bg-white rounded-lg shadow p-6 lg:col-span-1">
        <h3 class="text-lg font-semibold mb-4">Credited / Completed Subjects</h3>
        @if(empty($creditedSubjects))
            <p class="text-gray-500 text-sm">No credited subjects recorded yet.</p>
        @else
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Grade</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($creditedSubjects as [$subject, $grade])
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $subject->subject_code }}</td>
                            <td class="px-3 py-2">{{ $subject->subject_name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ number_format($grade->final_grade, 2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Subjects To Retake -->
    <div class="bg-white rounded-lg shadow p-6 lg:col-span-1">
        <h3 class="text-lg font-semibold mb-4">Subjects To Retake</h3>
        @if(empty($subjectsToRetake))
            <p class="text-gray-500 text-sm">No failed subjects on record.</p>
        @else
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Last Grade</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($subjectsToRetake as [$subject, $grade])
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $subject->subject_code }}</td>
                            <td class="px-3 py-2">{{ $subject->subject_name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap text-red-600">
                                @if($grade && $grade->final_grade)
                                    {{ number_format($grade->final_grade, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Subjects Still To Take -->
    <div class="bg-white rounded-lg shadow p-6 lg:col-span-1">
        <h3 class="text-lg font-semibold mb-4">Subjects Still To Take</h3>
        @if(empty($subjectsToTake))
            <p class="text-gray-500 text-sm">All subjects in the curriculum have records.</p>
        @else
            <div class="overflow-x-auto max-h-80">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-3 py-2 text-left font-medium text-gray-500 uppercase">Year/Sem</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($subjectsToTake as $subject)
                        <tr>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $subject->subject_code }}</td>
                            <td class="px-3 py-2">{{ $subject->subject_name }}</td>
                            <td class="px-3 py-2 whitespace-nowrap">{{ $subject->year_level }}-{{ $subject->semester }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<script>
    function convertNumericGrade(percentage) {
        if (percentage === null || percentage === '') return '-';
        percentage = parseFloat(percentage);
        if (isNaN(percentage)) return '-';
        if (percentage >= 97) return 1.0;
        if (percentage >= 94) return 1.25;
        if (percentage >= 91) return 1.5;
        if (percentage >= 88) return 1.75;
        if (percentage >= 85) return 2.0;
        if (percentage >= 82) return 2.25;
        if (percentage >= 79) return 2.5;
        if (percentage >= 76) return 2.75;
        if (percentage >= 75) return 3.0;
        return 5.0;
    }

    function filterGradeInput(value) {
        let filtered = value.replace(/[^0-9.]/g, '');
        const parts = filtered.split('.');
        if (parts.length > 2) {
            filtered = parts[0] + '.' + parts.slice(1).join('');
        }
        if (parts[0] && parts[0].length > 2) {
            parts[0] = parts[0].substring(0, 2);
        }
        if (parts[1] && parts[1].length > 2) {
            parts[1] = parts[1].substring(0, 2);
        }
        return parts[0] + (parts[1] !== undefined ? '.' + parts[1] : '');
    }

    function clampGrade(value) {
        if (value === '') return '';
        let num = parseFloat(value);
        if (isNaN(num)) return '';
        if (num < 74) num = 74;
        if (num > 99.99) num = 99.99;
        return num.toFixed(2);
    }

    document.querySelectorAll('.grade-input').forEach(input => {
        input.addEventListener('input', function() {
            let raw = this.value;
            let filtered = filterGradeInput(raw);
            if (filtered !== raw) {
                this.value = filtered;
            }
            const subjectCode = this.dataset.subject;
            const equivSpan = document.getElementById('equiv-' + subjectCode);
            const val = this.value;
            if (val === '') {
                equivSpan.textContent = '-';
            } else {
                equivSpan.textContent = convertNumericGrade(val).toFixed(2);
            }
        });

        input.addEventListener('blur', function() {
            let val = this.value;
            let clamped = clampGrade(val);
            if (clamped !== val) {
                this.value = clamped;
                this.dispatchEvent(new Event('input'));
            }
        });
    });

    document.querySelectorAll('.inc-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const subjectCode = this.dataset.subject;
            const gradeInput = document.querySelector(`input[name="grades[${subjectCode}][value]"]`);
            const equivSpan = document.getElementById('equiv-' + subjectCode);
            if (gradeInput) {
                gradeInput.disabled = this.checked;
                if (this.checked) {
                    gradeInput.value = '';
                    equivSpan.textContent = 'INC';
                }
            }
        });
    });

    const numericToPercentageMap = {
        1.0: 96,
        1.25: 94,
        1.5: 92,
        1.75: 89,
        2.0: 87,
        2.25: 84,
        2.5: 82,
        2.75: 79,
        3.0: 75,
        5.0: 74
    };

    const numericInput = document.getElementById('numeric_grade_input');
    const percentInput = document.getElementById('grade_percentage_input');

    if (numericInput && percentInput) {
        numericInput.addEventListener('input', function() {
            const numeric = parseFloat(this.value);
            let matched = null;
            for (let key in numericToPercentageMap) {
                if (Math.abs(numeric - parseFloat(key)) < 0.01) {
                    matched = numericToPercentageMap[key];
                    break;
                }
            }
            if (matched !== null) {
                percentInput.value = matched;
            } else {
                percentInput.value = '';
            }
        });
    }

    if (percentInput) {
        percentInput.addEventListener('input', function() {
            let raw = this.value;
            let filtered = filterGradeInput(raw);
            if (filtered !== raw) {
                this.value = filtered;
            }
        });
        percentInput.addEventListener('blur', function() {
            let val = this.value;
            let clamped = clampGrade(val);
            if (clamped !== val) {
                this.value = clamped;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const subjectSelect = document.getElementById('subjectSelect');
        const submitBtn = document.getElementById('submitSubjectBtn');
        const selectedUnitsDiv = document.getElementById('selectedUnits');
        const semesterWarning = document.getElementById('semesterWarning');
        const unitWarning = document.getElementById('unitWarning');
        const subjectPreview = document.getElementById('subjectPreview');
        const currentUnits = {{ $currentSemesterUnits ?? 0 }};
        const maxUnits = {{ $student->max_units_allowed ?? 20 }};
        const isGraduating = {{ ($student->is_graduating ?? false) ? 'true' : 'false' }};
        const currentSemester = {{ $defaultSemester }};
        
        subjectSelect.addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            
            if (!this.value) {
                submitBtn.disabled = true;
                selectedUnitsDiv.textContent = 'Select a subject';
                semesterWarning.innerHTML = '';
                unitWarning.innerHTML = '';
                subjectPreview.classList.add('hidden');
                return;
            }
            
            if (selected.disabled) {
                semesterWarning.innerHTML = `
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        This subject cannot be added because it is already passed or enrolled.
                    </div>
                `;
                submitBtn.disabled = true;
                subjectPreview.classList.add('hidden');
                return;
            }
            
            const units = parseFloat(selected.dataset.units);
            const subjectCode = selected.value;
            const subjectName = selected.text.split('–')[1]?.split('(')[0]?.trim() || subjectCode;
            const subjectSemester = parseInt(selected.dataset.semester);
            
            const newTotal = currentUnits + units;
            
            selectedUnitsDiv.innerHTML = `<span class="font-bold">${units}</span> units`;
            
            semesterWarning.innerHTML = '';
            unitWarning.innerHTML = '';
            
            if (subjectSemester !== currentSemester) {
                semesterWarning.innerHTML = `
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                        Note: This subject is from Semester ${subjectSemester} but you are adding it to Semester ${currentSemester}.
                    </div>
                `;
            }
            
            let canAdd = true;
            
            if (newTotal > maxUnits) {
                if (isGraduating) {
                    unitWarning.innerHTML = `
                        <div class="bg-purple-100 border border-purple-400 text-purple-700 px-4 py-3 rounded">
                            Total would be ${newTotal} units (exceeds normal ${maxUnits} limit). This is allowed as the student is graduating.
                        </div>
                    `;
                    canAdd = true;
                } else {
                    unitWarning.innerHTML = `
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            Cannot add this subject. Total would be ${newTotal} units, exceeding the maximum allowed ${maxUnits} units.
                        </div>
                    `;
                    canAdd = false;
                }
            }
            
            subjectPreview.innerHTML = `
                <div class="grid grid-cols-2 gap-2 text-sm">
                    <div><span class="font-semibold">Subject Code:</span> ${subjectCode}</div>
                    <div><span class="font-semibold">Units:</span> ${units}</div>
                    <div class="col-span-2"><span class="font-semibold">Subject Name:</span> ${subjectName}</div>
                    <div><span class="font-semibold">Current Semester Units:</span> ${currentUnits}</div>
                    <div><span class="font-semibold">New Total Units:</span> 
                        <span class="${newTotal > maxUnits ? (isGraduating ? 'text-purple-600' : 'text-red-600') : 'text-green-600'} font-bold">
                            ${newTotal}
                        </span>
                    </div>
                </div>
            `;
            subjectPreview.classList.remove('hidden');
            
            submitBtn.disabled = !canAdd;
        });

        document.getElementById('addSubjectBtn').addEventListener('click', function() {
            document.getElementById('addSubjectForm').classList.remove('hidden');
        });

        document.getElementById('cancelAddSubject').addEventListener('click', function() {
            document.getElementById('addSubjectForm').classList.add('hidden');
            document.getElementById('addSubjectFormElement').reset();
            if (subjectSelect) subjectSelect.value = '';
            if (submitBtn) submitBtn.disabled = true;
            if (selectedUnitsDiv) selectedUnitsDiv.textContent = 'Select a subject';
            if (semesterWarning) semesterWarning.innerHTML = '';
            if (unitWarning) unitWarning.innerHTML = '';
            if (subjectPreview) subjectPreview.classList.add('hidden');
        });
    });
</script>
@endsection