@extends('layouts.admin')

@section('title', 'Alumni & Inactive Students')

@section('content')
@if(session('info'))
    <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-3 mb-4 text-sm rounded-r-lg" role="alert">
        {{ session('info') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow-sm p-4">
    <!-- Header with Stats -->
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-4">
            <h2 class="text-xl font-bold text-gray-800">Alumni & Inactive Records</h2>
            <div class="flex gap-2">
                <span class="px-3 py-1 bg-purple-100 text-purple-800 text-xs font-medium rounded-full">
                    Alumni: {{ $totalAlumni }}
                </span>
                <span class="px-3 py-1 bg-gray-100 text-gray-800 text-xs font-medium rounded-full">
                    Dropped: {{ $totalDropped }}
                </span>
            </div>
        </div>
    </div>

    <!-- Search & Filters -->
    <div class="mb-3 flex flex-wrap items-center gap-2">
        <div class="flex-1">
            <input type="text" id="searchInput" placeholder="Search by name, student no., email..." 
                   class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500">
        </div>
        <div>
            <select id="filterType" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500">
                <option value="">All Types</option>
                <option value="Graduated">Alumni</option>
                <option value="Dropped">Dropped</option>
            </select>
        </div>
        <div>
            <select id="filterCourse" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-purple-500">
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
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student No.</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Year/Sem</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Final GPA</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 text-sm" 
                    data-type="{{ $student->academic_status == 'Graduated' ? 'Graduated' : 'Dropped' }}"
                    data-course="{{ $student->course_code }}">
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->student_no }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->full_name }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->course_code }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->year_level }}-{{ $student->semester }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs font-medium">
                        @if($student->cumulative_gpa)
                            <span class="{{ $student->cumulative_gpa >= 85 ? 'text-green-600' : 'text-gray-600' }}">
                                {{ number_format($student->cumulative_gpa, 2) }}
                            </span>
                        @else
                            <span class="text-gray-400">N/A</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        @if($student->academic_status == 'Graduated')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-purple-100 text-purple-800">
                                <i class="fas fa-graduation-cap mr-1 text-[8px]"></i> Alumni
                            </span>
                        @elseif($student->enrollment_status == 'Dropped')
                            <span class="px-1.5 py-0.5 inline-flex text-[10px] leading-4 font-medium rounded-full bg-gray-100 text-gray-800">
                                <i class="fas fa-times-circle mr-1 text-[8px]"></i> Dropped
                            </span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                        <!-- Eye icon with from=alumni -->
                        <a href="{{ route('admin.students.show', ['id' => $student->id, 'from' => 'alumni']) }}" 
                           class="text-purple-600 hover:text-purple-900 mr-2" 
                           title="View">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        
                        <!-- ===== UPDATED: Delete form with from parameter ===== -->
                        <form action="{{ url('admin/students/' . $student->id . '/delete') }}" method="POST" class="inline">
                            @csrf
                            <input type="hidden" name="from" value="alumni">
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this record?')" title="Delete">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                        <!-- =================================================== -->
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-3 text-center text-sm text-gray-500">
                        No alumni or inactive students found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination with from parameter -->
    <div class="mt-4 text-sm">
        {{ $students->appends(['from' => 'alumni'])->links() }}
    </div>
</div>

<script>
    // Filter function
    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const typeFilter = document.getElementById('filterType').value;
        const courseFilter = document.getElementById('filterCourse').value;
        const rows = document.querySelector('#studentsTable tbody').rows;
        
        for (let row of rows) {
            if (row.cells.length === 1) continue;
            
            const studentNo = row.cells[0].textContent.toLowerCase();
            const fullName = row.cells[1].textContent.toLowerCase();
            const rowType = row.dataset.type;
            const rowCourse = row.dataset.course;
            
            const matchesSearch = studentNo.includes(searchTerm) || fullName.includes(searchTerm);
            const matchesType = !typeFilter || rowType === typeFilter;
            const matchesCourse = !courseFilter || rowCourse === courseFilter;
            
            if (matchesSearch && matchesType && matchesCourse) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('filterType').addEventListener('change', filterTable);
    document.getElementById('filterCourse').addEventListener('change', filterTable);
</script>
@endsection