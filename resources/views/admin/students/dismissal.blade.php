@extends('layouts.admin')

@section('title', 'Dismissal Management')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 text-sm inline-flex items-center">
        <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm p-4">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h2 class="text-xl font-bold text-rose-800">Dismissal Management</h2>
            <p class="text-sm text-gray-500 mt-1">Students marked for dismissal require confirmation to drop from the system.</p>
        </div>
        <span class="text-sm text-gray-500">Total: {{ $students->total() }}</span>
    </div>


    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 mb-4 text-sm rounded-r-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search & Filters -->
    <div class="mb-3 flex flex-wrap items-center gap-2">
        <div class="flex-1">
            <input type="text" id="searchInput" placeholder="Search by name, student no., email..." 
                   class="w-full px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-rose-500">
        </div>
        <div>
            <select id="filterYear" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-rose-500">
                <option value="">All Years</option>
                <option value="1">1st Year</option>
                <option value="2">2nd Year</option>
                <option value="3">3rd Year</option>
                <option value="4">4th Year</option>
            </select>
        </div>
        <div>
            <select id="filterCourse" class="px-3 py-1.5 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-rose-500">
                <option value="">All Courses</option>
                @foreach($courses as $course)
                    <option value="{{ $course->course_code }}">{{ $course->course_code }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Students Table with Confirm Drop Button -->
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm" id="studentsTable">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student No.</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year/Sem</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GPA</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Failed Units</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 text-sm" 
                    data-year="{{ $student->year_level }}"
                    data-course="{{ $student->course_code }}">
                    <td class="px-4 py-2 whitespace-nowrap text-xs font-mono">{{ $student->student_no }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->full_name }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->course_code }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->year_level }}-{{ $student->semester }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        <span class="font-semibold text-red-600">
                            {{ number_format($student->cumulative_gpa ?? 0, 2) }}%
                        </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                        <span class="text-red-600 font-medium">
                            {{ $student->latestEvaluation->total_units_failed ?? 0 }} units
                        </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                        <form action="{{ route('admin.students.confirm-drop', $student->id) }}" method="POST" class="inline" onsubmit="return confirmDrop('{{ $student->full_name }}')">
                            @csrf
                            <input type="hidden" name="from" value="dismissal">
                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1 rounded text-xs flex items-center gap-1">
                                <i class="fas fa-trash-alt text-xs"></i>
                                Confirm Drop
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-3 text-center text-sm text-gray-500">
                        No students marked for dismissal at this time.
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

<script>
    function confirmDrop(studentName) {
        return confirm(`⚠️ WARNING: Are you sure you want to dismiss ${studentName}?\n\nThis action will:\n- Mark the student as DISMISSED\n- Move them to alumni/dropped list\n- This cannot be undone.\n\nClick OK to confirm dismissal.`);
    }

    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const yearFilter = document.getElementById('filterYear').value;
        const courseFilter = document.getElementById('filterCourse').value;
        const rows = document.querySelector('#studentsTable tbody').rows;
        
        for (let row of rows) {
            if (row.cells.length === 1) continue;
            
            const studentNo = row.cells[0].textContent.toLowerCase();
            const fullName = row.cells[1].textContent.toLowerCase();
            const yearCell = row.cells[3].textContent.trim().split('-')[0];
            const rowCourse = row.dataset.course || row.cells[2].textContent.trim();
            
            const matchesSearch = studentNo.includes(searchTerm) || fullName.includes(searchTerm);
            const matchesYear = !yearFilter || yearCell === yearFilter;
            const matchesCourse = !courseFilter || rowCourse === courseFilter;
            
            if (matchesSearch && matchesYear && matchesCourse) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    }

    document.getElementById('searchInput').addEventListener('keyup', filterTable);
    document.getElementById('filterYear').addEventListener('change', filterTable);
    document.getElementById('filterCourse').addEventListener('change', filterTable);
</script>
@endsection