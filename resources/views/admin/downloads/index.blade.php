@extends('layouts.admin')

@section('title', 'Downloads')

@section('content')
<div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
    <!-- Header with icon - Medium size -->
    <div class="px-5 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-download text-red-600 text-base"></i>
            </div>
            <div>
                <h2 class="text-lg font-semibold text-gray-800">Download Evaluation Reports</h2>
                <p class="text-xs text-gray-500 mt-0.5">Generate PDF reports for student evaluations</p>
            </div>
        </div>
    </div>

    <!-- Info Notice - Medium -->
    <div class="mx-5 mt-4 bg-blue-50 rounded-lg border border-blue-100 p-3 flex items-start gap-3">
        <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center flex-shrink-0">
            <i class="fas fa-info-circle text-blue-600 text-xs"></i>
        </div>
        <p class="text-sm text-blue-700 leading-relaxed">
            Select academic year, semester, and student to generate report.
        </p>
    </div>

    <!-- Form Section - Medium -->
    <div class="p-5">
        <form method="GET" action="{{ url('admin/downloads/report') }}" class="max-w-md" id="downloadForm">
            <!-- Academic Year -->
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">
                    <i class="fas fa-calendar-alt text-gray-400 mr-1.5 text-[10px]"></i>
                    Academic Year <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select name="academic_year" id="academicYear" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-50 appearance-none bg-white" required>
                        <option value="" class="text-gray-400">-- Select Academic Year --</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" class="text-gray-700">{{ $year }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                </div>
            </div>

            <!-- Semester -->
            <div class="mb-4">
                <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">
                    <i class="fas fa-layer-group text-gray-400 mr-1.5 text-[10px]"></i>
                    Semester <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <select name="semester" id="semester" class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-50 appearance-none bg-white" required>
                        <option value="" class="text-gray-400">-- Select Semester --</option>
                        @foreach($semesters as $key => $label)
                            <option value="{{ $key }}" class="text-gray-700">{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none">
                        <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                    </div>
                </div>
            </div>

            <!-- Student (Required) - IMPROVED SEARCH -->
            <div class="mb-5">
                <label class="block text-xs font-medium text-gray-600 uppercase tracking-wider mb-1.5">
                    <i class="fas fa-user-graduate text-gray-400 mr-1.5 text-[10px]"></i>
                    Student <span class="text-red-500">*</span>
                </label>
                
                <!-- Search input that filters and auto-selects -->
                <div class="relative mb-2">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400 text-sm"></i>
                    </div>
                    <input type="text" id="studentSearch" placeholder="Type to search and select student..." autocomplete="off"
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-200 rounded-lg focus:outline-none focus:border-red-500 focus:ring-2 focus:ring-red-50">
                </div>
                
                <!-- Compact student list (appears on search) -->
                <div id="studentListContainer" class="border border-gray-200 rounded-lg max-h-48 overflow-y-auto hidden">
                    @foreach($students as $student)
                    <div class="student-item px-3 py-2 border-b border-gray-100 last:border-0 hover:bg-red-50 cursor-pointer transition-colors" 
                         data-id="{{ $student->id }}"
                         data-name="{{ $student->full_name }}"
                         data-number="{{ $student->student_no }}">
                        <div class="flex items-center justify-between">
                            <div>
                                <span class="text-sm font-medium text-gray-800">{{ $student->full_name }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ $student->student_no }}</span>
                            </div>
                            <i class="fas fa-chevron-right text-gray-400 text-[10px]"></i>
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <!-- Selected student indicator -->
                <div id="selectedStudentBadge" class="hidden mt-2">
                    <div class="flex items-center gap-2 bg-red-50 border border-red-200 rounded-lg p-2">
                        <i class="fas fa-check-circle text-red-600 text-xs"></i>
                        <span class="text-xs text-red-700 flex-1" id="selectedStudentInfo"></span>
                        <button type="button" id="changeStudent" class="text-red-600 hover:text-red-800 text-xs font-medium">
                            Change
                        </button>
                    </div>
                </div>
                
                <!-- Hidden select for form submission (now required) -->
                <select name="student_id" id="studentSelect" class="hidden" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students as $student)
                        <option value="{{ $student->id }}">{{ $student->id }}</option>
                    @endforeach
                </select>
                
                <!-- Student count -->
                <p class="text-xs text-gray-400 mt-1.5">
                    <i class="fas fa-users mr-1 text-[10px]"></i>
                    {{ count($students) }} students available
                </p>
                
                <!-- Student validation message -->
                <p id="studentValidationMessage" class="text-xs text-red-500 mt-1 hidden">
                    Please select a student
                </p>
            </div>

            <!-- Submit Button - Disabled by default -->
            <button type="submit" id="downloadBtn" class="w-full bg-gradient-to-r from-red-400 to-red-500 text-white font-medium py-2.5 px-4 rounded-lg flex items-center justify-center gap-2 text-sm cursor-not-allowed opacity-60" disabled>
                <i class="fas fa-file-pdf text-xs"></i>
                Download PDF Report
            </button>
            
            <!-- Validation message -->
            <p id="validationMessage" class="text-xs text-red-500 mt-2 text-center hidden">
                Please select Academic Year, Semester, and Student to download
            </p>
        </form>
    </div>
</div>

<script>
    // Students data from PHP
    const students = @json($students);
    const searchInput = document.getElementById('studentSearch');
    const studentList = document.getElementById('studentListContainer');
    const studentItems = document.querySelectorAll('.student-item');
    const selectedBadge = document.getElementById('selectedStudentBadge');
    const selectedInfo = document.getElementById('selectedStudentInfo');
    const studentSelect = document.getElementById('studentSelect');
    const changeBtn = document.getElementById('changeStudent');
    const studentValidationMessage = document.getElementById('studentValidationMessage');
    
    // Download button validation elements
    const academicYear = document.getElementById('academicYear');
    const semester = document.getElementById('semester');
    const downloadBtn = document.getElementById('downloadBtn');
    const validationMessage = document.getElementById('validationMessage');
    const downloadForm = document.getElementById('downloadForm');

    // Function to check if all required fields are filled
    function validateForm() {
        const yearSelected = academicYear.value !== '';
        const semSelected = semester.value !== '';
        const studentSelected = studentSelect.value !== '';
        
        if (yearSelected && semSelected && studentSelected) {
            downloadBtn.disabled = false;
            downloadBtn.classList.remove('cursor-not-allowed', 'opacity-60', 'from-red-400', 'to-red-500');
            downloadBtn.classList.add('cursor-pointer', 'from-red-600', 'to-red-700', 'hover:from-red-700', 'hover:to-red-800');
            validationMessage.classList.add('hidden');
            studentValidationMessage.classList.add('hidden');
            return true;
        } else {
            downloadBtn.disabled = true;
            downloadBtn.classList.add('cursor-not-allowed', 'opacity-60', 'from-red-400', 'to-red-500');
            downloadBtn.classList.remove('cursor-pointer', 'from-red-600', 'to-red-700', 'hover:from-red-700', 'hover:to-red-800');
            
            // Show appropriate validation message
            if (!yearSelected || !semSelected) {
                validationMessage.classList.remove('hidden');
            } else {
                validationMessage.classList.add('hidden');
            }
            
            if (!studentSelected && yearSelected && semSelected) {
                studentValidationMessage.classList.remove('hidden');
            } else {
                studentValidationMessage.classList.add('hidden');
            }
            
            return false;
        }
    }

    // Add event listeners to required fields
    academicYear.addEventListener('change', validateForm);
    semester.addEventListener('change', validateForm);

    // Prevent form submission if validation fails
    downloadForm.addEventListener('submit', function(e) {
        if (!validateForm()) {
            e.preventDefault();
        }
    });

    // Search functionality - show and filter list as you type
    searchInput.addEventListener('input', function() {
        const search = this.value.toLowerCase().trim();
        
        if (search.length > 0) {
            // Show the list
            studentList.classList.remove('hidden');
            
            // Filter items
            studentItems.forEach(item => {
                const name = item.dataset.name.toLowerCase();
                const number = item.dataset.number.toLowerCase();
                
                if (name.includes(search) || number.includes(search)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        } else {
            // Hide list when search is empty
            studentList.classList.add('hidden');
        }
    });

    // Select student when clicked
    studentItems.forEach(item => {
        item.addEventListener('click', function() {
            const id = this.dataset.id;
            const name = this.dataset.name;
            const number = this.dataset.number;
            
            // Update hidden select (for form submission)
            studentSelect.value = id;
            
            // Show selected badge with student info
            selectedInfo.textContent = `${name} (${number})`;
            selectedBadge.classList.remove('hidden');
            
            // Hide search input and list
            searchInput.value = '';
            searchInput.classList.add('hidden');
            studentList.classList.add('hidden');
            
            // Re-validate form
            validateForm();
        });
    });

    // Change selected student (clear selection)
    changeBtn.addEventListener('click', function() {
        // Clear hidden select
        studentSelect.value = '';
        
        // Hide badge
        selectedBadge.classList.add('hidden');
        
        // Show search input again and focus it
        searchInput.classList.remove('hidden');
        searchInput.focus();
        
        // Re-validate form
        validateForm();
    });

    // Hide list when clicking outside
    document.addEventListener('click', function(e) {
        if (!searchInput.contains(e.target) && !studentList.contains(e.target)) {
            studentList.classList.add('hidden');
        }
    });

    // Allow Enter key to select first visible item
    searchInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const firstVisibleItem = document.querySelector('.student-item[style="display: block"]');
            if (firstVisibleItem) {
                firstVisibleItem.click();
            }
        }
    });

    // Initial validation check
    validateForm();
</script>

<style>
    /* Smooth transitions */
    select, input, button {
        transition: all 0.2s ease;
    }
    
    /* Custom focus ring */
    select:focus, input:focus {
        border-color: #ef4444;
        box-shadow: 0 0 0 3px #fef2f2;
    }
    
    /* Hover effects for enabled button only */
    button:not(:disabled):hover {
        transform: translateY(-1px);
    }
    
    button:not(:disabled):active {
        transform: translateY(0);
    }
    
    /* Better dropdown appearance */
    select {
        appearance: none;
        background-image: none;
        cursor: pointer;
    }
    
    /* Disabled select style */
    select:disabled {
        background-color: #f9fafb;
        cursor: not-allowed;
    }
    
    /* Student list scrollbar */
    #studentListContainer {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f1f1;
    }
    
    #studentListContainer::-webkit-scrollbar {
        width: 4px;
    }
    
    #studentListContainer::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    #studentListContainer::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    
    #studentListContainer::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }
</style>
@endsection