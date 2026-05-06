{{-- resources/views/admin/inc/index.blade.php --}}
@extends('layouts.admin')

@section('title', 'INC Management')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">INC Grade Management</h2>
        <p class="text-sm text-gray-500 mt-1">Monitor and manage all incomplete grades</p>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-between items-center mb-6">
        <div class="space-x-2">
            <a href="{{ route('admin.inc.process-expired') }}" class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-lg hover:bg-yellow-700" onclick="return confirm('Process expired INCs? This will mark them as Failed.')">
                <i class="fas fa-clock mr-2"></i> Process Expired
            </a>
        </div>

        <!-- Search/Filter -->
        <div class="flex space-x-2">
            <select id="statusFilter" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="expired">Expired</option>
                <option value="completed">Completed</option>
            </select>
            <input type="text" id="searchInput" placeholder="Search student..." class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
        </div>
    </div>

    <!-- INC Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Student</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">School Year</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Sem</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date Granted</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Deadline</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($incGrades as $inc)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $inc->student->full_name }}</div>
                        <div class="text-xs text-gray-500">{{ $inc->student->student_no }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $inc->subject_code }}</div>
                        <div class="text-xs text-gray-500">{{ $inc->subject->subject_name ?? '' }}</div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $inc->school_year }}</td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        @if($inc->semester == 1) 1st
                        @elseif($inc->semester == 2) 2nd
                        @else Summer
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $inc->inc_granted_at ? $inc->inc_granted_at->format('M d, Y') : 'N/A' }}</td>
                    <td class="px-6 py-4">
                        @if($inc->inc_deadline)
                            <span class="text-sm {{ $inc->isExpiredInc() ? 'text-red-600' : 'text-gray-600' }}">
                                {{ $inc->inc_deadline->format('M d, Y') }}
                            </span>
                            @if(!$inc->inc_completed_at && !$inc->isExpiredInc())
                                <div class="text-xs text-gray-400">{{ $inc->inc_days_remaining }} days left</div>
                            @endif
                        @else
                            <span class="text-sm text-gray-400">No deadline</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        @if($inc->inc_completed_at)
                            <span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Completed</span>
                        @elseif($inc->isExpiredInc())
                            <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Expired</span>
                        @else
                            @php $days = $inc->inc_days_remaining; @endphp
                            @if($days && $days <= 7)
                                <span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Critical</span>
                            @elseif($days && $days <= 30)
                                <span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Expiring Soon</span>
                            @else
                                <span class="px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">Active</span>
                            @endif
                        @endif
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <!-- View button - always visible -->
                            <a href="{{ route('admin.inc.show', $inc->id) }}" class="text-blue-600 hover:text-blue-800" title="View">
                                <i class="fas fa-eye"></i>
                            </a>
                            
                            <!-- Complete button - only for active INCs (not completed, not expired) -->
                            @if(!$inc->inc_completed_at && !$inc->isExpiredInc() && $inc->grade_status === 'Incomplete')
                                <a href="{{ route('admin.inc.complete-form', $inc->id) }}" class="text-green-600 hover:text-green-800" title="Complete">
                                    <i class="fas fa-check-circle"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">
                        <i class="fas fa-inbox text-3xl text-gray-300 mb-2"></i>
                        <p>No INC grades found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $incGrades->links() }}
    </div>
</div>

<!-- Simple Filter Script -->
<script>
    document.getElementById('statusFilter').addEventListener('change', function() {
        const status = this.value;
        const url = new URL(window.location.href);
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        window.location.href = url.toString();
    });

    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            const search = this.value;
            const url = new URL(window.location.href);
            if (search) {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }
            window.location.href = url.toString();
        }
    });
</script>
@endsection