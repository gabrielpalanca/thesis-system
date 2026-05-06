@extends('layouts.admin')

@section('title', 'All Students')

@section('content')
@if(session('info'))
    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-3 mb-4 text-sm rounded-r-lg" role="alert">
        {{ session('info') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow-sm p-4">
    <!-- Action Buttons -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold"></h2>
        <div class="flex gap-2">
            <!-- Batch Actions Dropdown -->
            <div class="relative">
                <button id="batchActionsBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 text-sm rounded-lg inline-flex items-center">
                    <i class="fas fa-tasks mr-1 text-xs"></i>
                    Batch Actions
                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="batchDropdown" class="hidden absolute right-0 mt-1 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                    <button id="bulkEditBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center" disabled>
                        <i class="fas fa-edit mr-2 text-gray-400 w-4"></i> Update Selected
                    </button>
                    <button id="evaluateSelectedBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center" disabled>
                        <i class="fas fa-check-circle mr-2 text-gray-400 w-4"></i> Evaluate Selected
                    </button>
                </div>
            </div>

            <!-- Single Action - Add Student -->
            <a href="{{ route('admin.students.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 text-sm rounded-lg inline-flex items-center">
                <i class="fas fa-plus mr-1 text-xs"></i>
                Add Student
            </a>

            <!-- Import Actions Dropdown -->
            <div class="relative">
                <button id="importActionsBtn" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 text-sm rounded-lg inline-flex items-center">
                    <i class="fas fa-download mr-1 text-xs"></i>
                    Import
                    <svg class="w-3 h-3 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div id="importDropdown" class="hidden absolute right-0 mt-1 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50">
                    <button id="importBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                        <i class="fas fa-users mr-2 text-gray-400 w-4"></i> Import Students
                    </button>
                    <button id="importSubjectGradesBtn" class="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                        <i class="fas fa-book mr-2 text-gray-400 w-4"></i> Import Subject Grades
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Import Students Modal -->
    <div id="importModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-4 border w-80 shadow-lg rounded-md bg-white">
            <div class="mt-2">
                <h3 class="text-base font-medium text-gray-900">Import Students</h3>
                <form action="{{ route('admin.students.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mt-2">
                        <p class="text-xs text-gray-500 mb-2">
                            Upload Excel/CSV with: <strong>student_no, first name, last name, course_code, year_level, semester, academic_year</strong>
                        </p>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full border border-gray-300 p-1.5 text-sm rounded">
                    </div>
                    <div class="flex items-center justify-end gap-3 mt-3">
                        <button type="button" id="cancelImport" class="bg-gray-500 hover:bg-gray-600 text-white text-sm py-1.5 px-3 rounded">
                            Cancel
                        </button>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm py-1.5 px-3 rounded">
                            Upload
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="mb-3 flex flex-wrap items-center gap-2">
        <div class="flex-1">
            <input type="text" id="searchInput" placeholder="Search by name, student no., email..." 
                   class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-red-500">
        </div>
        <div>
            <select id="filterYear" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-red-500">
                <option value="">All Years</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>
        </div>
        <div>
            <select id="filterStatus" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-red-500">
                <option value="">All Types</option>
                <option value="Regular">Regular</option>
                <option value="Irregular">Irregular</option>
                <option value="Probationary">Probationary</option>
                <option value="Graduated">Graduated</option>
                <option value="For Dismissal">For Dismissal</option>
            </select>
        </div>
        <div>
            <select id="filterCourse" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-red-500">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->course_code }}">{{ $course->course_code }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Students Table -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm" id="studentsTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        <input type="checkbox" id="selectAll" class="rounded">
                    </th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student No.</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year/Sem</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 text-sm" 
                    data-year="{{ $student->year_level }}"
                    data-status="{{ $student->academic_status }}"
                    data-course="{{ $student->course_code }}">
                    <td class="px-4 py-2 whitespace-nowrap">
                        <input type="checkbox" name="selected_students[]" value="{{ $student->id }}" class="student-checkbox rounded">
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->student_no }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->full_name }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->course_code }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->year_level }}-{{ $student->semester }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        @if($student->academic_status == 'Regular')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-green-100 text-green-800">Reg</span>
                        @elseif($student->academic_status == 'Irregular')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-yellow-100 text-yellow-800">Irreg</span>
                        @elseif($student->academic_status == 'Probationary')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-orange-100 text-orange-800">Prob</span>
                        @elseif($student->academic_status == 'Graduated')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-purple-100 text-purple-800">Grad</span>
                        @elseif($student->academic_status == 'For Dismissal')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-red-100 text-red-800">Dismiss</span>
                        @else
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-gray-100 text-gray-800">{{ substr($student->academic_status, 0, 4) }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                        <a href="{{ route('admin.students.show', $student->id) }}" class="text-blue-600 hover:text-blue-900 mr-2" title="View">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        <form action="{{ url('admin/students/' . $student->id . '/delete') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this student?')" title="Delete">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-3 text-center text-sm text-gray-500">
                        No students found. <a href="{{ route('admin.students.create') }}" class="text-red-600 hover:underline">Add one now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4 text-sm">
        {{ $students->links() }}
    </div>
</div>

<!-- Evaluate Selected Modal -->
<div id="evaluateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-4 border w-80 shadow-lg rounded-md bg-white">
        <div class="mt-2">
            <h3 class="text-base font-medium text-gray-900">Evaluate Selected Students</h3>
            <div class="mt-2 px-4 py-2">
                <p class="text-xs text-gray-500 mb-3">Choose academic year and semester</p>
                <form id="evaluateForm" method="POST" action="{{ route('admin.students.evaluate-selected') }}">
                    @csrf
                    <div id="selectedIdsContainer"></div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-xs font-medium mb-1">Academic Year</label>
                        <input type="text" name="academic_year" value="{{ date('Y') . '-' . (date('Y')+1) }}" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded" required>
                    </div>
                    <div class="mb-3">
                        <label class="block text-gray-700 text-xs font-medium mb-1">Semester</label>
                        <select name="semester" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded" required>
                            <option value="1">First Sem</option>
                            <option value="2">Second Sem</option>
                            <option value="3">Summer</option>
                        </select>
                    </div>
                    <div class="flex items-center justify-end gap-2">
                        <button type="button" id="cancelEvaluate" class="bg-gray-500 hover:bg-gray-600 text-white text-sm py-1.5 px-3 rounded">
                            Cancel
                        </button>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white text-sm py-1.5 px-3 rounded">
                            Evaluate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Import Subject Grades Modal - WITH SEMESTER FIELD -->
<div id="importSubjectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-2">
            <h3 class="text-lg font-medium text-gray-900 mb-3">Import Subject Grades</h3>
            <form action="{{ route('admin.grades.import-subject') }}" method="POST" enctype="multipart/form-data" id="importGradesForm">
                @csrf
                <div class="space-y-3">
                    <p class="text-xs text-gray-500">
                        Upload CSV with: <strong>student_no, grade, is_inc, numeric_grade</strong>
                    </p>
                    
                    <!-- Course Selection -->
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-1">Course *</label>
                        <select id="courseSelect" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            <option value="">-- Select Course --</option>
                            @foreach($courses as $course)
                                <option value="{{ $course->course_code }}">{{ $course->course_code }} - {{ $course->course_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <!-- Subject Selection -->
                    <div id="subjectSelectionArea">
                        <label class="block text-gray-700 text-sm font-medium mb-1">Subject *</label>
                        <select id="subjectSelect" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" disabled required>
                            <option value="">-- Select course first --</option>
                        </select>
                    </div>
                    
                    <!-- Selected Subject Display -->
                    <div id="selectedSubjectDisplay" class="hidden p-3 bg-indigo-50 border border-indigo-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-xs text-indigo-600 font-medium">Selected Subject:</span>
                                <span id="selectedSubjectCode" class="font-bold text-indigo-800 ml-1"></span>
                                <span id="selectedSubjectName" class="text-sm text-gray-600 ml-2"></span>
                            </div>
                            <button type="button" id="changeSubjectBtn" class="text-xs text-indigo-600 hover:text-indigo-800 underline">
                                Change
                            </button>
                        </div>
                    </div>
                    
                    <!-- Hidden input for subject code -->
                    <input type="hidden" name="subject_code" id="hiddenSubjectCode" value="">
                    
                    <!-- Academic Year -->
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-1">Academic Year *</label>
                        <select name="school_year" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            @foreach($academicYears as $year)
                                <option value="{{ $year->school_year }}" {{ $year->is_current ? 'selected' : '' }}>
                                    {{ $year->school_year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- ===== SEMESTER FIELD - ADDED BACK ===== -->
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-1">Semester *</label>
                        <select name="semester" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-indigo-500" required>
                            <option value="1">First Semester</option>
                            <option value="2">Second Semester</option>
                            <option value="3">Summer</option>
                        </select>
                    </div>
                    <!-- ===================================== -->

                    <!-- File Upload -->
                    <div>
                        <label class="block text-gray-700 text-sm font-medium mb-1">File *</label>
                        <input type="file" name="file" accept=".xlsx,.xls,.csv" class="w-full border border-gray-300 p-2 text-sm rounded-lg" required>
                    </div>
                </div>
                <div class="flex items-center justify-end gap-3 mt-5">
                    <button type="button" id="cancelImportSubject" class="bg-gray-500 hover:bg-gray-600 text-white text-sm py-2 px-4 rounded-lg">
                        Cancel
                    </button>
                    <button type="submit" id="submitImportBtn" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm py-2 px-4 rounded-lg" disabled>
                        Upload Grades
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Dropdown Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const batchBtn = document.getElementById('batchActionsBtn');
        const batchDropdown = document.getElementById('batchDropdown');
        
        batchBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            batchDropdown.classList.toggle('hidden');
            importDropdown.classList.add('hidden');
        });

        const importBtn = document.getElementById('importActionsBtn');
        const importDropdown = document.getElementById('importDropdown');
        
        importBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            importDropdown.classList.toggle('hidden');
            batchDropdown.classList.add('hidden');
        });

        document.addEventListener('click', function(e) {
            if (!batchBtn.contains(e.target) && !batchDropdown.contains(e.target)) {
                batchDropdown.classList.add('hidden');
            }
            if (!importBtn.contains(e.target) && !importDropdown.contains(e.target)) {
                importDropdown.classList.add('hidden');
            }
        });

        batchDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
        
        importDropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });
    });

    // Import Students Modal
    document.getElementById('importBtn').addEventListener('click', function() {
        document.getElementById('importModal').style.display = 'block';
        document.getElementById('importDropdown').classList.add('hidden');
    });
    
    document.getElementById('cancelImport').addEventListener('click', function() {
        document.getElementById('importModal').style.display = 'none';
    });
    
    window.addEventListener('click', function(event) {
        if (event.target == document.getElementById('importModal')) {
            document.getElementById('importModal').style.display = 'none';
        }
    });

    // Select All functionality
    const selectAllCheckbox = document.getElementById('selectAll');
    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    const bulkEditBtn = document.getElementById('bulkEditBtn');
    const evaluateSelectedBtn = document.getElementById('evaluateSelectedBtn');
    const batchActionsBtn = document.getElementById('batchActionsBtn');
    const evaluateModal = document.getElementById('evaluateModal');
    const selectedIdsContainer = document.getElementById('selectedIdsContainer');
    const cancelEvaluate = document.getElementById('cancelEvaluate');

    function updateButtons() {
        const anyChecked = Array.from(studentCheckboxes).some(cb => cb.checked);
        
        bulkEditBtn.disabled = !anyChecked;
        evaluateSelectedBtn.disabled = !anyChecked;
        
        if (anyChecked) {
            bulkEditBtn.classList.remove('text-gray-400', 'cursor-not-allowed');
            bulkEditBtn.classList.add('text-gray-700');
            evaluateSelectedBtn.classList.remove('text-gray-400', 'cursor-not-allowed');
            evaluateSelectedBtn.classList.add('text-gray-700');
            batchActionsBtn.disabled = false;
        } else {
            bulkEditBtn.classList.add('text-gray-400', 'cursor-not-allowed');
            bulkEditBtn.classList.remove('text-gray-700');
            evaluateSelectedBtn.classList.add('text-gray-400', 'cursor-not-allowed');
            evaluateSelectedBtn.classList.remove('text-gray-700');
            batchActionsBtn.disabled = true;
        }
    }

    selectAllCheckbox.addEventListener('change', function() {
        studentCheckboxes.forEach(cb => cb.checked = this.checked);
        updateButtons();
    });

    studentCheckboxes.forEach(cb => {
        cb.addEventListener('change', function() {
            if (!this.checked) {
                selectAllCheckbox.checked = false;
            } else {
                const allChecked = Array.from(studentCheckboxes).every(c => c.checked);
                selectAllCheckbox.checked = allChecked;
            }
            updateButtons();
        });
    });

    bulkEditBtn.addEventListener('click', function() {
        if (this.disabled) return;
        const selected = [];
        studentCheckboxes.forEach(cb => {
            if (cb.checked) selected.push(cb.value);
        });
        if (selected.length > 0) {
            const url = '{{ url("admin/students/bulk/edit") }}?selected_students[]=' + selected.join('&selected_students[]=');
            window.location.href = url;
        }
    });

    evaluateSelectedBtn.addEventListener('click', function() {
        if (this.disabled) return;
        selectedIdsContainer.innerHTML = '';
        studentCheckboxes.forEach(cb => {
            if (cb.checked) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'student_ids[]';
                input.value = cb.value;
                selectedIdsContainer.appendChild(input);
            }
        });
        evaluateModal.style.display = 'block';
        document.getElementById('batchDropdown').classList.add('hidden');
    });

    cancelEvaluate.addEventListener('click', function() {
        evaluateModal.style.display = 'none';
    });

    window.addEventListener('click', function(event) {
        if (event.target == evaluateModal) {
            evaluateModal.style.display = 'none';
        }
    });

    // Filter function
    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const yearFilter = document.getElementById('filterYear').value;
        const statusFilter = document.getElementById('filterStatus').value;
        const courseFilter = document.getElementById('filterCourse').value;
        const rows = document.querySelector('#studentsTable tbody').rows;
        
        for (let row of rows) {
            if (row.cells.length === 1) continue;
            
            const studentNo = row.cells[1].textContent.toLowerCase();
            const fullName = row.cells[2].textContent.toLowerCase();
            const course = row.cells[3].textContent.toLowerCase();
            const yearCell = row.cells[4].textContent.trim().split('-')[0];
            const statusSpan = row.cells[5].querySelector('span');
            const statusText = statusSpan ? statusSpan.textContent.trim() : '';
            const rowCourse = row.dataset.course || row.cells[3].textContent.trim();
            
            const matchesSearch = studentNo.includes(searchTerm) || fullName.includes(searchTerm) || course.includes(searchTerm);
            const matchesYear = !yearFilter || yearCell === yearFilter;
            const matchesStatus = !statusFilter || statusText === statusFilter;
            const matchesCourse = !courseFilter || rowCourse === courseFilter;
            
            if (matchesSearch && matchesYear && matchesStatus && matchesCourse) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('filterYear').addEventListener('change', filterTable);
    document.getElementById('filterStatus').addEventListener('change', filterTable);
    document.getElementById('filterCourse').addEventListener('change', filterTable);

    // Import Subject Grades Modal - IMPROVED LOGIC
    document.addEventListener('DOMContentLoaded', function() {
        const importSubjectBtn = document.getElementById('importSubjectGradesBtn');
        const importSubjectModal = document.getElementById('importSubjectModal');
        const cancelImportSubject = document.getElementById('cancelImportSubject');
        const courseSelect = document.getElementById('courseSelect');
        const subjectSelect = document.getElementById('subjectSelect');
        const selectedSubjectDisplay = document.getElementById('selectedSubjectDisplay');
        const selectedSubjectCode = document.getElementById('selectedSubjectCode');
        const selectedSubjectName = document.getElementById('selectedSubjectName');
        const hiddenSubjectCode = document.getElementById('hiddenSubjectCode');
        const changeSubjectBtn = document.getElementById('changeSubjectBtn');
        const submitImportBtn = document.getElementById('submitImportBtn');
        const subjectSelectionArea = document.getElementById('subjectSelectionArea');
        
        let subjectsData = []; // Store subjects for reference
        
        // Open modal
        if (importSubjectBtn && importSubjectModal && cancelImportSubject) {
            importSubjectBtn.addEventListener('click', function() {
                importSubjectModal.style.display = 'block';
                document.getElementById('importDropdown').classList.add('hidden');
                // Reset form state
                resetImportForm();
            });
            
            cancelImportSubject.addEventListener('click', function() {
                importSubjectModal.style.display = 'none';
                resetImportForm();
            });
            
            window.addEventListener('click', function(event) {
                if (event.target == importSubjectModal) {
                    importSubjectModal.style.display = 'none';
                    resetImportForm();
                }
            });
        }

        // Reset form function
        function resetImportForm() {
            courseSelect.value = '';
            subjectSelect.innerHTML = '<option value="">-- Select course first --</option>';
            subjectSelect.disabled = true;
            selectedSubjectDisplay.classList.add('hidden');
            subjectSelectionArea.classList.remove('hidden');
            hiddenSubjectCode.value = '';
            submitImportBtn.disabled = true;
        }
        
        // Course selection change - load subjects
        if (courseSelect) {
            courseSelect.addEventListener('change', function() {
                const courseCode = this.value;
                if (!courseCode) {
                    subjectSelect.innerHTML = '<option value="">-- Select course first --</option>';
                    subjectSelect.disabled = true;
                    selectedSubjectDisplay.classList.add('hidden');
                    subjectSelectionArea.classList.remove('hidden');
                    hiddenSubjectCode.value = '';
                    submitImportBtn.disabled = true;
                    return;
                }

                subjectSelect.disabled = false;
                subjectSelect.innerHTML = '<option value="">Loading subjects...</option>';
                
                // Reset selected subject display
                selectedSubjectDisplay.classList.add('hidden');
                subjectSelectionArea.classList.remove('hidden');
                hiddenSubjectCode.value = '';
                submitImportBtn.disabled = true;

                fetch(`/admin/subjects/by-course/${courseCode}`)
                    .then(response => response.json())
                    .then(data => {
                        subjectsData = data;
                        let options = '<option value="">-- Select Subject --</option>';
                        data.forEach(subject => {
                            options += `<option value="${subject.subject_code}" data-name="${subject.subject_name}">${subject.subject_code} - ${subject.subject_name}</option>`;
                        });
                        subjectSelect.innerHTML = options;
                    })
                    .catch(error => {
                        console.error('Error loading subjects:', error);
                        subjectSelect.innerHTML = '<option value="">Error loading subjects</option>';
                    });
            });
        }
        
        // Subject selection - show selected subject clearly
        if (subjectSelect) {
            subjectSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const subjectCode = this.value;
                
                if (!subjectCode) {
                    selectedSubjectDisplay.classList.add('hidden');
                    subjectSelectionArea.classList.remove('hidden');
                    hiddenSubjectCode.value = '';
                    submitImportBtn.disabled = true;
                    return;
                }
                
                const subjectName = selectedOption.getAttribute('data-name') || selectedOption.text.split(' - ')[1] || '';
                
                // Store selected subject
                hiddenSubjectCode.value = subjectCode;
                selectedSubjectCode.textContent = subjectCode;
                selectedSubjectName.textContent = subjectName;
                
                // Hide dropdown area, show selected subject display
                subjectSelectionArea.classList.add('hidden');
                selectedSubjectDisplay.classList.remove('hidden');
                submitImportBtn.disabled = false;
            });
        }
        
        // Change subject button - go back to selection
        if (changeSubjectBtn) {
            changeSubjectBtn.addEventListener('click', function() {
                selectedSubjectDisplay.classList.add('hidden');
                subjectSelectionArea.classList.remove('hidden');
                subjectSelect.value = '';
                hiddenSubjectCode.value = '';
                submitImportBtn.disabled = true;
            });
        }
    });
</script>
@endsection