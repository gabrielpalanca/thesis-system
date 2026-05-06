@extends('layouts.admin')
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
    
    {{-- Error Messages --}}
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
        @csrf
        
        {{-- Full Name (Read-only since it shouldn't be changed) --}}
        <div>
            <label class="block text-gray-700 font-semibold">Full Name</label>
            <input type="text" value="{{ Auth::guard('admin')->user()->full_name }}" 
                   class="w-full border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
        
        {{-- Email with Domain Validation --}}
        <div>
            <label class="block text-gray-700 font-semibold">Email <span class="text-red-500">*</span></label>
            <input type="email" name="email" value="{{ old('email', Auth::guard('admin')->user()->email) }}" 
                   class="w-full border rounded px-3 py-2 @error('email') border-red-500 @enderror" 
                   placeholder="admin@shc.edu.ph" required>
            <p class="text-sm text-gray-500 mt-1">
                Must use <span class="font-mono bg-gray-100 px-1">shc domain</span>
            </p>
            @error('email')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        
    
        
        {{-- Password Update Section --}}
        <div class="border-t pt-4 mt-4">
            <h3 class="text-lg font-semibold mb-3">Update Password</h3>
            
            {{-- New Password --}}
            <div class="mb-3">
                <label class="block text-gray-700 font-semibold">New Password</label>
                <input type="password" name="password" 
                       class="w-full border rounded px-3 py-2 @error('password') border-red-500 @enderror"
                       placeholder="Enter new password">
                <p class="text-xs text-gray-500 mt-1">Leave blank to keep current password</p>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            {{-- Confirm Password --}}
            <div class="mb-2">
                <label class="block text-gray-700 font-semibold">Re-type Password</label>
                <input type="password" name="password_confirmation" 
                       class="w-full border rounded px-3 py-2"
                       placeholder="Re-type new password">
            </div>
        </div>
        
        {{-- Submit Button --}}
        <div class="flex justify-end pt-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded transition duration-200">
                Update Profile
            </button>
        </div>
    </form>
</div>
@endsection