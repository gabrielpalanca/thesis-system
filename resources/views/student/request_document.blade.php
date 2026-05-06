@extends('layouts.student')
@section('title', 'Request Document')
@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4">Request Document</h2>
    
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
    
    {{-- Cooldown Warning --}}
    @if(session('cooldown'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
            ⏳ {{ session('cooldown') }}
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
    
    {{-- Cooldown Timer Display --}}
    <div id="cooldownTimer" class="hidden mb-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-yellow-600 mr-2 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span class="text-yellow-700">Please wait <span id="timerSeconds" class="font-bold">60</span> seconds before sending another request.</span>
        </div>
    </div>
    
    <form method="POST" action="{{ route('student.profile.request_document') }}" id="requestForm">
        @csrf
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold mb-2">Select Academic Year/Semester</label>
            <select name="academic_option" id="academicOption" class="w-full border rounded px-3 py-2 @error('academic_option') border-red-500 @enderror" required>
                <option value="">-- Select an option --</option>
                @foreach($options as $option)
                    <option value="{{ $option['academic_year'] }}-{{ $option['year_level'] }}-{{ $option['semester'] }}">
                        {{ $option['display_text'] }}
                    </option>
                @endforeach
            </select>
            @error('academic_option')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex justify-between items-center">
            <a href="{{ route('student.profile') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                Cancel
            </a>
            <button type="submit" id="submitBtn" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Send Request
            </button>
        </div>
    </form>
    
    <div class="mt-4 text-sm text-gray-500">
        <p>📋 Your request will be sent to the admin for processing.</p>
        <p class="text-xs mt-1 flex items-center">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            You can only send one request every 60 seconds to prevent spam.
        </p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('requestForm');
    const submitBtn = document.getElementById('submitBtn');
    const cooldownTimer = document.getElementById('cooldownTimer');
    const timerSeconds = document.getElementById('timerSeconds');
    const academicSelect = document.getElementById('academicOption');
    
    const COOLDOWN_KEY = 'lastDocumentRequest';
    const COOLDOWN_TIME = 60; // 60 seconds
    
    // Check if there's an active cooldown from localStorage
    function checkCooldown() {
        const lastRequestTime = localStorage.getItem(COOLDOWN_KEY);
        
        if (lastRequestTime) {
            const elapsed = Math.floor((Date.now() - parseInt(lastRequestTime)) / 1000);
            
            if (elapsed < COOLDOWN_TIME) {
                // Still in cooldown
                const remaining = COOLDOWN_TIME - elapsed;
                startCooldownTimer(remaining);
                return true;
            } else {
                // Cooldown expired
                localStorage.removeItem(COOLDOWN_KEY);
                return false;
            }
        }
        return false;
    }
    
    // Start cooldown timer
    function startCooldownTimer(seconds) {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        cooldownTimer.classList.remove('hidden');
        
        let remaining = seconds;
        timerSeconds.textContent = remaining;
        
        const timer = setInterval(() => {
            remaining--;
            timerSeconds.textContent = remaining;
            
            if (remaining <= 0) {
                clearInterval(timer);
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                cooldownTimer.classList.add('hidden');
                localStorage.removeItem(COOLDOWN_KEY);
            }
        }, 1000);
        
        // Store timer ID to clear if needed
        window.cooldownTimer = timer;
    }
    
    // Check cooldown on page load
    checkCooldown();
    
    // Form submission handler
    form.addEventListener('submit', function(e) {
        // Validate that an option is selected
        if (!academicSelect.value) {
            e.preventDefault();
            alert('Please select an academic year and semester.');
            return false;
        }
        
        // Check cooldown again before submission
        if (checkCooldown()) {
            e.preventDefault();
            return false;
        }
        
        // Store current time in localStorage
        localStorage.setItem(COOLDOWN_KEY, Date.now().toString());
        
        // Disable button to prevent double submission
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Sending...';
        
        // Allow form to submit normally
        return true;
    });
    
    // Prevent double-click on submit button
    let submitting = false;
    submitBtn.addEventListener('click', function(e) {
        if (submitting || submitBtn.disabled) {
            e.preventDefault();
            return;
        }
        submitting = true;
        setTimeout(() => {
            submitting = false;
        }, 1000);
    });
});
</script>

<style>
.opacity-50 {
    opacity: 0.5;
}
.cursor-not-allowed {
    cursor: not-allowed;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>
@endsection