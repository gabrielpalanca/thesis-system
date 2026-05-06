@extends('layouts.student')
@section('title', 'My Profile')
@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">My Profile</h2>
    
    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif
    
    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if(isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag && $errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Student Information Display --}}
    <div class="space-y-4">
        @php
            $student = Auth::guard('student')->user();
        @endphp
        
        <div>
            <label class="block text-gray-700 font-semibold">Student No.</label>
            <input type="text" value="{{ $student->student_no }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
        </div>
        
        <div>
            <label class="block text-gray-700 font-semibold">Full Name</label>
            <input type="text" value="{{ $student->full_name }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
        </div>
        
        <div>
            <label class="block text-gray-700 font-semibold">Email</label>
            <input type="email" value="{{ $student->email }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
        </div>
        
        <div>
            <label class="block text-gray-700 font-semibold">Course Code</label>
            <input type="text" value="{{ $student->course_code }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-semibold">Year Level</label>
                <input type="number" value="{{ $student->year_level }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold">Semester</label>
                <input type="number" value="{{ $student->semester }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
            </div>
        </div>
        
        <div>
            <label class="block text-gray-700 font-semibold">Academic Year</label>
            <input type="text" value="{{ $student->academic_year }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
        </div>
        
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-gray-700 font-semibold">Academic Status</label>
                <input type="text" value="{{ $student->academic_status }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
            </div>
            <div>
                <label class="block text-gray-700 font-semibold">Enrollment Status</label>
                <input type="text" value="{{ $student->enrollment_status }}" class="w-full border rounded px-3 py-2 bg-gray-50" readonly>
            </div>
        </div>
    </div>

    {{-- Check for pending request --}}
    @php
        use Illuminate\Support\Facades\DB;
        
        $pendingRequest = false;
        $hasApprovedRequest = false;
        
        if ($student) {
            $pendingRequest = DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'profile_edit_request')
                ->where('status', 'pending')
                ->exists();
                
            $hasApprovedRequest = DB::table('notifications')
                ->where('user_id', $student->id)
                ->where('type', 'profile_edit_approved')
                ->where('status', 'approved')
                ->exists();
        }
    @endphp

    {{-- Pending Request Message --}}
    @if($pendingRequest)
        <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
            <div class="flex items-center text-yellow-700">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>⏳ Your profile edit request is pending admin approval.</span>
            </div>
        </div>
    @endif

    {{-- Approved Profile Edit Form --}}
    @if($hasApprovedRequest)
        <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
            <h3 class="text-lg font-semibold text-green-800 mb-3 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                </svg>
                ✏️ Edit Your Profile (Approved)
            </h3>
            
            <form method="POST" action="{{ route('student.profile.update') }}">
                @csrf
                
                {{-- Email Field with Domain Validation --}}
                <div class="mb-4">
                    <label class="block text-gray-700 font-semibold mb-2">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $student->email) }}" 
                           class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror"
                           placeholder="student@shc.edu.ph">
                    <p class="text-xs text-gray-500 mt-1">
                        Must end with <span class="font-mono bg-gray-100 px-1">@shc.edu</span> or <span class="font-mono bg-gray-100 px-1">@shc.edu.ph</span>
                    </p>
                </div>
                
               
                {{-- Password Update Section --}}
                <div class="mb-4 p-3 bg-white rounded border">
                    <h4 class="font-semibold mb-3">Change Password (Optional)</h4>
                    
                    <div class="mb-3">
                        <label class="block text-gray-700 text-sm mb-1">New Password</label>
                        <input type="password" name="password" 
                               class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror"
                               placeholder="Enter new password">
                    </div>
                    
                    <div class="mb-2">
                        <label class="block text-gray-700 text-sm mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation" 
                               class="w-full border rounded px-3 py-2"
                               placeholder="Re-type new password">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Minimum 8 characters</p>
                </div>
                
                {{-- Submit Button --}}
                <div class="flex justify-end">
                    <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded transition duration-200">
                        Update Profile
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- Action Buttons --}}
    <div class="mt-6 space-y-3">
        {{-- Request Profile Edit Button (hidden if pending or approved) --}}
        @if(!$pendingRequest && !$hasApprovedRequest)
            <form method="POST" action="{{ route('student.profile.request_edit') }}">
                @csrf
                <button type="submit" class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded transition duration-200">
                    ✏️ Request Profile Edit
                </button>
            </form>
        @endif

        {{-- Request Document Button --}}
        <a href="{{ route('student.request_document') }}" 
           class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded text-center transition duration-200">
            📄 Request Document
        </a>
    </div>

    {{-- Quick Stats Card --}}
    <div class="mt-6 bg-gray-50 p-4 rounded border">
        <h3 class="font-semibold text-lg mb-3">Current Average</h3>
        <div class="grid grid-cols-2 gap-3 text-sm">
            <div>
                <span class="text-gray-600">GPA:</span>
                <span class="font-bold ml-1">{{ $student->cumulative_gpa ?? 'N/A' }}</span>
            </div>
            <div>
                <span class="text-gray-600">Units Earned:</span>
                <span class="font-bold ml-1">{{ $student->total_units_earned ?? '0' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection