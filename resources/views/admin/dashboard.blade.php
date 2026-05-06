@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Header - Clean premium (notification icon removed) -->
    <div class="mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Welcome, Admin</h1>
            <div class="flex items-center gap-3 mt-1">
                <span class="text-xs font-medium text-gray-500">{{ now()->format('l, F j, Y') }}</span>
                <span class="flex items-center gap-1.5">
                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                    <span class="text-xs font-medium text-emerald-600">Live</span>
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Cards - Clickable -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <!-- Total Active Students - Clickable -->
        <a href="{{ route('admin.students.filtered', 'active') }}" class="bg-white rounded-xl border border-gray-200 p-4 hover:border-blue-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Students</span>
                <div class="w-8 h-8 bg-blue-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-blue-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-gray-900">{{ $totalStudents }}</p>
            <p class="text-xs text-gray-400 mt-1">Current students in system</p>
        </a>

        <!-- Passers - Clickable -->
        <a href="{{ route('admin.students.filtered', 'passers') }}" class="bg-white rounded-xl border border-gray-200 p-4 hover:border-emerald-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Passers</span>
                <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-circle text-emerald-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-emerald-700">{{ $totalPassers }}</p>
            <p class="text-xs text-gray-400 mt-1">Qualified to proceed</p>
        </a>

        <!-- At Risk - Clickable -->
        <a href="{{ route('admin.students.filtered', 'at-risk') }}" class="bg-white rounded-xl border border-gray-200 p-4 hover:border-amber-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">At Risk</span>
                <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exclamation-circle text-amber-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-amber-700">{{ $totalAtRisk }}</p>
            <p class="text-xs text-gray-400 mt-1">Have failing grades</p>
        </a>

        <!-- Evaluated Today - Clickable -->
        <a href="{{ route('admin.students.filtered', 'evaluated-today') }}" class="bg-white rounded-xl border border-gray-200 p-4 hover:border-indigo-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">Evaluated Students Today</span>
                <div class="w-8 h-8 bg-indigo-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-check text-indigo-600 text-sm"></i>
                </div>
            </div>
            <p class="text-2xl font-semibold text-indigo-700">{{ $evaluatedToday }}</p>
            <p class="text-xs text-gray-400 mt-1">Last 24 hours</p>
        </a>
    </div>

    <!-- Status Cards - Clickable -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-6">
        <!-- Conditional - Clickable -->
        <a href="{{ route('admin.students.filtered', 'conditional') }}" class="bg-amber-50 rounded-xl border border-amber-100 p-3 hover:border-amber-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-semibold text-amber-800 uppercase tracking-wider">Conditional</span>
                <i class="fas fa-exclamation-triangle text-amber-600 text-xs"></i>
            </div>
            <p class="text-lg font-semibold text-amber-800">{{ $statusCounts['CONDITIONAL_PROCEED'] ?? 0 }}</p>
            <p class="text-[9px] text-amber-600/70 mt-0.5">May proceed with conditions</p>
        </a>

        <!-- Probation - Clickable -->
        <a href="{{ route('admin.students.filtered', 'probation') }}" class="bg-blue-50 rounded-xl border border-blue-100 p-3 hover:border-blue-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-semibold text-blue-800 uppercase tracking-wider">Probation</span>
                <i class="fas fa-book-open text-blue-600 text-xs"></i>
            </div>
            <p class="text-lg font-semibold text-blue-800">{{ $statusCounts['ACADEMIC_PROBATION'] }}</p>
            <p class="text-[9px] text-blue-600/70 mt-0.5">Under academic monitoring</p>
        </a>

        <!-- Dismissal - Clickable (goes to special dismissal page) -->
        <a href="{{ route('admin.students.dismissal') }}" class="bg-rose-50 rounded-xl border border-rose-100 p-3 hover:border-rose-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-semibold text-rose-800 uppercase tracking-wider">Dismissal</span>
                <i class="fas fa-ban text-rose-600 text-xs"></i>
            </div>
            <p class="text-lg font-semibold text-rose-800">{{ $statusCounts['FOR_DISMISSAL'] }}</p>
            <p class="text-[9px] text-rose-600/70 mt-0.5">To be dismissed</p>
        </a>

        <!-- Unassessed - Clickable -->
        <a href="{{ route('admin.students.filtered', 'unassessed') }}" class="bg-gray-50 rounded-xl border border-gray-200 p-3 hover:border-gray-300 hover:shadow-md transition-all cursor-pointer block">
            <div class="flex items-center justify-between mb-1">
                <span class="text-[10px] font-semibold text-gray-600 uppercase tracking-wider">Unassessed</span>
                <i class="fas fa-question-circle text-gray-500 text-xs"></i>
            </div>
            <p class="text-lg font-semibold text-gray-700">{{ $statusCounts['UNASSESSED'] }}</p>
            <p class="text-[9px] text-gray-500 mt-0.5">Not yet evaluated</p>
        </a>
    </div>

    <!-- Grade Overview - Simplified (no GPA here) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <!-- Main Grade Card - Simplified -->
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 bg-indigo-50 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-indigo-600 text-sm"></i>
                    </div>
                    <h2 class="text-sm font-semibold text-gray-800">Grade Overview</h2>
                </div>
            </div>
            
            <div class="grid grid-cols-2 gap-6">
                <!-- Average Grade -->
                <div>
                    <p class="text-xs text-gray-500 mb-2">Average GPA</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-semibold text-gray-900">{{ number_format($averageGPA, 2) ?? 'N/A' }}</span>
                        <span class="text-sm text-gray-400">%</span>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2">Overall performance</p>
                </div>
                
                <!-- Converted Grade -->
                <div>
                    <p class="text-xs text-gray-500 mb-2">Converted Grade</p>
                    <div class="flex items-baseline gap-1">
                        <span class="text-3xl font-semibold text-indigo-700">{{ is_numeric($convertedGrade) ? number_format($convertedGrade, 2) : $convertedGrade }}</span>
                        
                    </div>
                    <p class="text-[10px] text-gray-400 mt-2">Scale conversion</p>
                </div>
            </div>
        </div>

        <!-- Conversion Reference -->
        <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-6 h-6 bg-indigo-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-exchange-alt text-indigo-600 text-[10px]"></i>
                </div>
                <span class="text-xs font-semibold text-gray-700">Grade Conversion</span>
            </div>
            <div class="grid grid-cols-5 gap-1">
                @php
                    $conversions = [
                        ['range' => '97-100', 'grade' => '1.0', 'class' => 'text-emerald-700'],
                        ['range' => '94-96', 'grade' => '1.25', 'class' => 'text-emerald-600'],
                        ['range' => '91-93', 'grade' => '1.5', 'class' => 'text-emerald-600'],
                        ['range' => '88-90', 'grade' => '1.75', 'class' => 'text-blue-600'],
                        ['range' => '85-87', 'grade' => '2.0', 'class' => 'text-blue-600'],
                        ['range' => '82-84', 'grade' => '2.25', 'class' => 'text-amber-600'],
                        ['range' => '79-81', 'grade' => '2.5', 'class' => 'text-amber-600'],
                        ['range' => '76-78', 'grade' => '2.75', 'class' => 'text-amber-600'],
                        ['range' => '75', 'grade' => '3.0', 'class' => 'text-orange-600'],
                        ['range' => '<75', 'grade' => '5.0', 'class' => 'text-red-600'],
                    ];
                @endphp
                
                @foreach($conversions as $conv)
                <div class="text-center p-1 {{ $loop->last ? 'bg-red-50 rounded' : '' }}">
                    <div class="text-[9px] font-medium text-gray-700">{{ $conv['range'] }}</div>
                    <div class="text-[10px] font-semibold {{ $conv['class'] }}">{{ $conv['grade'] }}</div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Students Table - With GPA column for each student -->
    <div class="bg-white rounded-xl border border-gray-200">
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 bg-indigo-50 rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-graduate text-indigo-600 text-xs"></i>
                </div>
                <h2 class="text-sm font-semibold text-gray-800">Recent Added Students</h2>
                <span class="text-[10px] font-medium bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ count($students) }}</span>
            </div>
            <div class="relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-xs"></i>
                <input type="text" id="searchInput" placeholder="Search..." 
                       class="pl-8 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:border-indigo-300 w-48">
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-sm" id="studentsTable">
                <thead>
                    <tr class="bg-gray-50/50">
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">No.</th>
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Name</th>
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Course</th>
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Year</th>
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">GPA</th>
                        <th class="px-4 py-2 text-left text-[10px] font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($students as $student)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-2.5 font-mono text-xs text-gray-600">{{ $student->student_no }}</td>
                        <td class="px-4 py-2.5 text-sm font-medium text-gray-900">{{ $student->full_name }}</td>
                        <td class="px-4 py-2.5 text-xs text-gray-600">{{ $student->course_code }}</td>
                        <td class="px-4 py-2.5 text-xs text-gray-600">{{ $student->year_level }}-{{ $student->semester }}</td>
                        <td class="px-4 py-2.5">
                            <span class="font-semibold {{ $student->cumulative_gpa >= 3.0 ? 'text-emerald-600' : ($student->cumulative_gpa >= 2.0 ? 'text-amber-600' : 'text-red-600') }}">
                                {{ number_format($student->cumulative_gpa, 2) }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5">
                            @if($student->latestEvaluation)
                                @php $status = $student->latestEvaluation->overall_status; @endphp
                                @if($status == 'QUALIFIED_TO_PROCEED')
                                    <span class="px-2 py-1 text-[9px] font-medium bg-emerald-100 text-emerald-700 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @elseif($status == 'CONDITIONAL_PROCEED')
                                    <span class="px-2 py-1 text-[9px] font-medium bg-amber-100 text-amber-700 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @elseif($status == 'ACADEMIC_PROBATION')
                                    <span class="px-2 py-1 text-[9px] font-medium bg-blue-100 text-blue-700 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @elseif($status == 'FOR_DISMISSAL')
                                    <span class="px-2 py-1 text-[9px] font-medium bg-rose-100 text-rose-700 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @elseif($status == 'NOT_QUALIFIED')
                                    <span class="px-2 py-1 text-[9px] font-medium bg-amber-100 text-amber-700 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @else
                                    <span class="px-2 py-1 text-[9px] font-medium bg-gray-100 text-gray-600 rounded">{{ str_replace('_', ' ', $status) }}</span>
                                @endif
                            @else
                                <span class="px-2 py-1 text-[9px] font-medium bg-gray-100 text-gray-600 rounded">NOT EVALUATED</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-3 text-center text-sm text-gray-500">
                            No active students found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="px-4 py-2 border-t border-gray-200 bg-gray-50/30">
            <p class="text-[10px] text-gray-500">Showing {{ count($students) }} students</p>
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const search = this.value.toLowerCase();
            const rows = document.querySelector('#studentsTable tbody').rows;
            for (let row of rows) {
                const studentNo = row.cells[0].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                row.style.display = (studentNo.includes(search) || name.includes(search)) ? '' : 'none';
            }
        });
    </script>

    <style>
        /* Custom scrollbar - minimal */
        ::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Consistent transitions */
        * {
            transition: background-color 0.2s ease, border-color 0.2s ease;
        }
        
        /* Table row hover */
        tbody tr {
            transition: background-color 0.2s ease;
        }
    </style>
@endsection