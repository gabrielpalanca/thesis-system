@extends('layouts.admin')

@section('title', $pageTitle ?? 'Filtered Students')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-800 text-sm inline-flex items-center">
        <i class="fas fa-arrow-left mr-1"></i> Back to Dashboard
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm p-4">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">{{ $pageTitle ?? 'Filtered Students' }}</h2>
        <span class="text-sm text-gray-500">Total: {{ $students->total() }}</span>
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
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student No.</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Year/Sem</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">GPA</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Evaluation Status</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($students as $student)
                <tr class="hover:bg-gray-50 text-sm" 
                    data-year="{{ $student->year_level }}"
                    data-course="{{ $student->course_code }}">
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->student_no }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $student->full_name }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->course_code }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">{{ $student->year_level }}-{{ $student->semester }}</td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        <span class="font-semibold {{ ($student->cumulative_gpa ?? 0) >= 75 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ number_format($student->cumulative_gpa ?? 0, 2) }}%
                        </span>
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap">
                        @if($student->latestEvaluation)
                            @php $status = $student->latestEvaluation->overall_status; @endphp
                            @if($status == 'QUALIFIED_TO_PROCEED')
                                <span class="px-2 py-1 text-[10px] font-medium bg-emerald-100 text-emerald-700 rounded">Qualified</span>
                            @elseif($status == 'CONDITIONAL_PROCEED')
                                <span class="px-2 py-1 text-[10px] font-medium bg-amber-100 text-amber-700 rounded">Conditional</span>
                            @elseif($status == 'ACADEMIC_PROBATION')
                                <span class="px-2 py-1 text-[10px] font-medium bg-blue-100 text-blue-700 rounded">Probation</span>
                            @elseif($status == 'FOR_DISMISSAL')
                                <span class="px-2 py-1 text-[10px] font-medium bg-rose-100 text-rose-700 rounded">For Dismissal</span>
                            @elseif($status == 'NOT_QUALIFIED')
                                <span class="px-2 py-1 text-[10px] font-medium bg-amber-100 text-amber-700 rounded">At Risk</span>
                            @else
                                <span class="px-2 py-1 text-[10px] font-medium bg-gray-100 text-gray-600 rounded">{{ str_replace('_', ' ', $status) }}</span>
                            @endif
                        @else
                            <span class="px-2 py-1 text-[10px] font-medium bg-gray-100 text-gray-600 rounded">Not Evaluated</span>
                        @endif
                    </td>
                    <td class="px-4 py-2 whitespace-nowrap text-xs">
                        <a href="{{ route('admin.students.show', $student->id) }}" class="text-blue-600 hover:text-blue-900 mr-2" title="View">
                            <i class="fas fa-eye text-xs"></i>
                        </a>
                        @if($filterType !== 'dismissal')
                        <form action="{{ url('admin/students/' . $student->id . '/delete') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this student?')" title="Delete">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-4 py-3 text-center text-sm text-gray-500">
                        No students found in this category.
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
    function filterTable() {
        const searchTerm = document.getElementById('searchInput').value.toLowerCase();
        const yearFilter = document.getElementById('filterYear').value;
        const courseFilter = document.getElementById('filterCourse').value;
        const rows = document.querySelector('#studentsTable tbody').rows;
        
        for (let row of rows) {
            if (row.cells.length === 1) continue;
            
            const studentNo = row.cells[0].textContent.toLowerCase();
            const fullName = row.cells[1].textContent.toLowerCase();
            const course = row.cells[2].textContent.toLowerCase();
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