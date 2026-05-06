{{-- resources/views/admin/inc/complete.blade.php --}}
@extends('layouts.admin')

@section('title', 'Complete INC')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h2 class="text-2xl font-semibold text-gray-800">Complete INC Grade</h2>
        <p class="text-sm text-gray-500 mt-1">Convert INC to final grade</p>
    </div>

    <!-- Summary Card -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">INC Summary</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs text-gray-500">Student</p>
                    <p class="text-sm font-medium text-gray-900">{{ $grade->student->full_name }}</p>
                    <p class="text-xs text-gray-500">{{ $grade->student->student_no }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Subject</p>
                    <p class="text-sm font-medium text-gray-900">{{ $grade->subject_code }}</p>
                    <p class="text-xs text-gray-500">{{ $grade->subject->subject_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Date Granted</p>
                    <p class="text-sm text-gray-700">{{ $grade->inc_granted_at->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Deadline</p>
                    <p class="text-sm {{ $grade->inc_deadline->isPast() ? 'text-red-600' : 'text-gray-700' }}">
                        {{ $grade->inc_deadline->format('M d, Y') }}
                        @if(!$grade->inc_deadline->isPast())
                            <span class="text-xs text-gray-500 ml-1">({{ $grade->inc_days_remaining }} days left)</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Complete Form -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h3 class="text-sm font-medium text-gray-700">Enter Final Grade</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.inc.complete', $grade->id) }}" method="POST">
                @csrf
                
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Final Grade (%) <span class="text-red-500">*</span>
                    </label>
                    <input type="number" 
                           name="final_grade" 
                           step="0.01" 
                           min="0" 
                           max="100"
                           required
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Enter grade (e.g., 85.50)">
                    <p class="text-xs text-gray-500 mt-1">
                        Passing grade: {{ $grade->subject->passing_grade ?? 75 }}%
                    </p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Remarks (Optional)
                    </label>
                    <textarea name="remarks" 
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Add any notes about this completion..."></textarea>
                </div>

                <!-- Grade Reference -->
                <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                    <p class="text-xs font-medium text-blue-800 mb-2">Grade Reference:</p>
                    <div class="grid grid-cols-5 gap-2 text-xs">
                        <div><span class="font-medium">97-100</span> → 1.0</div>
                        <div><span class="font-medium">94-96</span> → 1.25</div>
                        <div><span class="font-medium">91-93</span> → 1.5</div>
                        <div><span class="font-medium">88-90</span> → 1.75</div>
                        <div><span class="font-medium">85-87</span> → 2.0</div>
                        <div><span class="font-medium">82-84</span> → 2.25</div>
                        <div><span class="font-medium">79-81</span> → 2.5</div>
                        <div><span class="font-medium">76-78</span> → 2.75</div>
                        <div><span class="font-medium">75</span> → 3.0</div>
                        <div><span class="font-medium"><75</span> → 5.0</div>
                    </div>
                </div>

                <!-- Warning -->
                <div class="mb-6 p-4 bg-yellow-50 rounded-lg">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-yellow-600 mt-0.5 mr-2"></i>
                        <p class="text-xs text-yellow-700">
                            <span class="font-medium">Warning:</span> This action cannot be undone. 
                            The student's record will be permanently updated.
                        </p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('admin.inc.show', $grade->id) }}" 
                       class="px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700">
                        Complete INC
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection