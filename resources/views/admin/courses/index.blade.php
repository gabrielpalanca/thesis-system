@extends('layouts.admin')

@section('title', 'Courses')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Courses</h2>
        <a href="{{ route('admin.courses.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i> Add New Course
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Course Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Units Required</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duration (Years)</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($courses as $course)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $course->course_code }}</td>
                    <td class="px-6 py-4">{{ $course->course_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $course->total_units_required }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $course->duration_years }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="{{ route('admin.courses.edit', $course->id) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <button onclick="viewPrerequisites({{ $course->id }}, '{{ $course->course_code }}')" 
                                class="text-blue-600 hover:text-blue-900 mr-3">
                            <i class="fas fa-list"></i> Prerequisites
                        </button>
                        <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this course? This will also remove its curriculum.')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        No courses found. <a href="{{ route('admin.courses.create') }}" class="text-red-600 hover:underline">Add one now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Prerequisites Modal (READ-ONLY) -->
<div id="prerequisitesModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-4/5 max-w-5xl shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4 pb-2 border-b">
            <h3 class="text-xl font-bold text-gray-800" id="modalTitle">Prerequisites</h3>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times text-xl"></i>
            </button>
        </div>
        <div id="prerequisitesContent" class="overflow-y-auto max-h-96">
            <div class="text-center py-8">
                <i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i>
                <p class="mt-2 text-gray-500">Loading prerequisites...</p>
            </div>
        </div>
        <div class="mt-4 pt-2 border-t flex justify-end">
            <button onclick="closeModal()" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                Close
            </button>
        </div>
    </div>
</div>

<script>
function viewPrerequisites(courseId, courseCode) {
    const modal = document.getElementById('prerequisitesModal');
    const content = document.getElementById('prerequisitesContent');
    const title = document.getElementById('modalTitle');
    
    title.innerHTML = `Prerequisites - ${courseCode}`;
    content.innerHTML = '<div class="text-center py-8"><i class="fas fa-spinner fa-spin text-3xl text-gray-400"></i><p class="mt-2 text-gray-500">Loading prerequisites...</p></div>';
    modal.classList.remove('hidden');
    
    fetch(`/admin/courses/${courseId}/prerequisites`)
        .then(response => response.json())
        .then(data => {
            if (Object.keys(data.prerequisites).length === 0) {
                content.innerHTML = `
                    <div class="text-center py-8">
                        <i class="fas fa-check-circle text-3xl text-green-500"></i>
                        <p class="mt-2 text-gray-600">No prerequisites found for this course.</p>
                        <p class="text-sm text-gray-400">All subjects can be taken without prerequisites.</p>
                    </div>
                `;
                return;
            }
            
            let html = `
                <div class="space-y-4">
                    <p class="text-sm text-gray-600 mb-3">Showing subjects with prerequisites (${Object.keys(data.prerequisites).length} subjects)</p>
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Year/Sem</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subject Code</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Subject Name</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Prerequisite(s)</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Min Grade</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
            `;
            
            // Sort subjects by year level and semester
            const sortedSubjects = Object.values(data.prerequisites).sort((a, b) => {
                if (a.subject.year_level !== b.subject.year_level) {
                    return a.subject.year_level - b.subject.year_level;
                }
                return a.subject.semester - b.subject.semester;
            });
            
            for (const item of sortedSubjects) {
                const subject = item.subject;
                const prereqs = item.prerequisites;
                
                const prereqList = prereqs.map(p => {
                    let gradeText = '';
                    if (p.minimum_grade) {
                        gradeText = ` (Min ${p.minimum_grade}%)`;
                    }
                    return `${p.prerequisite_code} - ${p.prerequisiteSubject?.subject_name ?? ''}${gradeText}`;
                }).join('<br>');
                
                const minGrade = subject.passing_grade ? `${subject.passing_grade}%` : '75%';
                const yearSem = `Y${subject.year_level} S${subject.semester}`;
                
                html += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">${yearSem}</td>
                        <td class="px-4 py-3 text-sm font-medium text-gray-900">${subject.subject_code}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">${subject.subject_name}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">
                            <div class="space-y-1">
                                ${prereqList}
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">${minGrade}</td>
                    </tr>
                `;
            }
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            content.innerHTML = html;
        })
        .catch(error => {
            console.error('Error:', error);
            content.innerHTML = `
                <div class="text-center py-8">
                    <i class="fas fa-exclamation-triangle text-3xl text-red-500"></i>
                    <p class="mt-2 text-gray-600">Failed to load prerequisites.</p>
                    <p class="text-sm text-gray-400">Please try again.</p>
                </div>
            `;
        });
}

function closeModal() {
    document.getElementById('prerequisitesModal').classList.add('hidden');
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('prerequisitesModal');
    if (event.target == modal) {
        closeModal();
    }
}
</script>
@endsection