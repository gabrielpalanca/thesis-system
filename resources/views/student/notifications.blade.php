@extends('layouts.student')
@section('title', 'My Notifications')
@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">My Notifications</h2>
    
    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center" role="alert">
            <i class="fas fa-check-circle text-green-500 mr-2"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    
    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center" role="alert">
            <i class="fas fa-exclamation-circle text-red-500 mr-2"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif
    
    @php
        use Carbon\Carbon;
        
        // Separate notifications by type
        $academicAlerts = collect();
        $profileUpdates = collect();
        $documentConfirmations = collect();
        
        foreach($notifications as $note) {
            if ($note->type == 'academic_alert') {
                $academicAlerts->push($note);
            } elseif (in_array($note->type, ['profile_edit_approved', 'profile_edit_rejected'])) {
                $profileUpdates->push($note);
            } elseif ($note->type == 'request_confirmation') {
                $documentConfirmations->push($note);
            }
        }
        
        // Sort by created_at descending
        $academicAlerts = $academicAlerts->sortByDesc('created_at');
        $profileUpdates = $profileUpdates->sortByDesc('created_at');
        $documentConfirmations = $documentConfirmations->sortByDesc('created_at');
        
        // Get counts
        $totalAlerts = $academicAlerts->count();
        $totalProfileUpdates = $profileUpdates->count();
        $totalDocuments = $documentConfirmations->count();
        
        // Determine if showing all or recent only
        $showAllAlerts = request()->get('alerts') === 'all';
        $showAllProfiles = request()->get('profiles') === 'all';
        $showAllDocuments = request()->get('documents') === 'all';
        
        // Get displayed notifications (show 3 by default)
        $displayAlerts = $showAllAlerts ? $academicAlerts : $academicAlerts->take(3);
        $displayProfiles = $showAllProfiles ? $profileUpdates : $profileUpdates->take(3);
        $displayDocuments = $showAllDocuments ? $documentConfirmations : $documentConfirmations->take(3);
        
        $hasMoreAlerts = $totalAlerts > 3;
        $hasMoreProfiles = $totalProfileUpdates > 3;
        $hasMoreDocuments = $totalDocuments > 3;
    @endphp
    
    {{-- Academic Alerts Section --}}
    @if($totalAlerts > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-red-50 to-red-100 px-6 py-4 border-b border-red-200 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-red-500 rounded-lg p-2 mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Academic Alerts</h3>
                <span class="ml-3 bg-red-200 text-red-800 text-sm font-medium px-2.5 py-0.5 rounded-full">{{ $totalAlerts }}</span>
            </div>
            @if($hasMoreAlerts)
                <a href="{{ $showAllAlerts ? route('student.notifications') : route('student.notifications', ['alerts' => 'all']) }}" 
                   class="text-sm text-red-600 hover:text-red-800 font-medium flex items-center">
                    {{ $showAllAlerts ? 'Show Recent' : 'See All' }}
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @endif
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                @foreach($displayAlerts as $notification)
                    <div class="bg-red-50 border border-red-200 p-4 rounded-lg hover:shadow-md transition-shadow duration-200 relative group">
                        <div class="flex items-start">
                            <div class="bg-red-100 rounded-full p-2 mr-3">
                                <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium">{{ $notification->message }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-1 rounded mr-3 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Action Required
                                    </span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ Carbon::parse($notification->created_at)->format('M d, Y - h:i A') }}
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Delete Button --}}
                            <form action="{{ route('student.notifications.delete', $notification->id) }}" 
                                  method="POST" 
                                  class="opacity-0 group-hover:opacity-100 transition-opacity ml-2"
                                  onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 bg-white rounded-full p-1.5 shadow-sm hover:shadow-md transition-all" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if(!$showAllAlerts && $hasMoreAlerts)
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-500">
                        Showing 3 of {{ $totalAlerts }} academic alerts.
                        <a href="{{ route('student.notifications', ['alerts' => 'all']) }}" class="text-red-600 hover:underline font-medium ml-1">See all</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    {{-- Profile Updates Section --}}
    @if($totalProfileUpdates > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 px-6 py-4 border-b border-purple-200 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-purple-500 rounded-lg p-2 mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Profile Updates</h3>
                <span class="ml-3 bg-purple-200 text-purple-800 text-sm font-medium px-2.5 py-0.5 rounded-full">{{ $totalProfileUpdates }}</span>
            </div>
            @if($hasMoreProfiles)
                <a href="{{ $showAllProfiles ? route('student.notifications') : route('student.notifications', ['profiles' => 'all']) }}" 
                   class="text-sm text-purple-600 hover:text-purple-800 font-medium flex items-center">
                    {{ $showAllProfiles ? 'Show Recent' : 'See All' }}
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @endif
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                @foreach($displayProfiles as $notification)
                    @php
                        $isApproved = $notification->type == 'profile_edit_approved';
                        $bgColor = $isApproved ? 'bg-green-50' : 'bg-red-50';
                        $borderColor = $isApproved ? 'border-green-200' : 'border-red-200';
                        $iconColor = $isApproved ? 'text-green-600' : 'text-red-600';
                        $badgeColor = $isApproved ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                        $badgeText = $isApproved ? 'Approved' : 'Rejected';
                    @endphp
                    
                    <div class="{{ $bgColor }} border {{ $borderColor }} p-4 rounded-lg hover:shadow-md transition-shadow duration-200 relative group">
                        <div class="flex items-start">
                            <div class="bg-white rounded-full p-2 mr-3">
                                <svg class="w-4 h-4 {{ $iconColor }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($isApproved)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    @endif
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium">{{ $notification->message }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="{{ $badgeColor }} text-xs font-semibold px-2 py-1 rounded mr-3 flex items-center">
                                        @if($isApproved)
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        @else
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        @endif
                                        {{ $badgeText }}
                                    </span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ Carbon::parse($notification->created_at)->format('M d, Y - h:i A') }}
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Delete Button --}}
                            <form action="{{ route('student.notifications.delete', $notification->id) }}" 
                                  method="POST" 
                                  class="opacity-0 group-hover:opacity-100 transition-opacity ml-2"
                                  onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 bg-white rounded-full p-1.5 shadow-sm hover:shadow-md transition-all" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if(!$showAllProfiles && $hasMoreProfiles)
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-500">
                        Showing 3 of {{ $totalProfileUpdates }} profile updates.
                        <a href="{{ route('student.notifications', ['profiles' => 'all']) }}" class="text-purple-600 hover:underline font-medium ml-1">See all</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    {{-- Document Confirmations Section --}}
    @if($totalDocuments > 0)
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 px-6 py-4 border-b border-blue-200 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-blue-500 rounded-lg p-2 mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Document Requests</h3>
                <span class="ml-3 bg-blue-200 text-blue-800 text-sm font-medium px-2.5 py-0.5 rounded-full">{{ $totalDocuments }}</span>
            </div>
            @if($hasMoreDocuments)
                <a href="{{ $showAllDocuments ? route('student.notifications') : route('student.notifications', ['documents' => 'all']) }}" 
                   class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                    {{ $showAllDocuments ? 'Show Recent' : 'See All' }}
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            @endif
        </div>
        
        <div class="p-6">
            <div class="space-y-3">
                @foreach($displayDocuments as $notification)
                    <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg hover:shadow-md transition-shadow duration-200 relative group">
                        <div class="flex items-start">
                            <div class="bg-blue-100 rounded-full p-2 mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 font-medium">{{ $notification->message }}</p>
                                <div class="flex items-center mt-2">
                                    <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded mr-3 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Confirmed
                                    </span>
                                    <span class="text-xs text-gray-500 flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        {{ Carbon::parse($notification->created_at)->format('M d, Y - h:i A') }}
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Delete Button --}}
                            <form action="{{ route('student.notifications.delete', $notification->id) }}" 
                                  method="POST" 
                                  class="opacity-0 group-hover:opacity-100 transition-opacity ml-2"
                                  onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 bg-white rounded-full p-1.5 shadow-sm hover:shadow-md transition-all" title="Delete">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            @if(!$showAllDocuments && $hasMoreDocuments)
                <div class="mt-4 text-center">
                    <p class="text-sm text-gray-500">
                        Showing 3 of {{ $totalDocuments }} document requests.
                        <a href="{{ route('student.notifications', ['documents' => 'all']) }}" class="text-blue-600 hover:underline font-medium ml-1">See all</a>
                    </p>
                </div>
            @endif
        </div>
    </div>
    @endif
    
    {{-- Bulk Delete Options --}}
    @if($totalAlerts > 0 || $totalProfileUpdates > 0 || $totalDocuments > 0)
    <div class="bg-white rounded-lg shadow-md p-4 border border-gray-200">
        <details class="group">
            <summary class="text-sm text-gray-600 cursor-pointer hover:text-gray-800 font-medium flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
                Advanced Options
            </summary>
            <div class="mt-3 space-y-2">
                {{-- Delete all read notifications --}}
                <form action="{{ route('student.notifications.delete-read') }}" method="POST" 
                      onsubmit="return confirm('Delete all read notifications? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete all read notifications
                    </button>
                </form>
                
                {{-- Delete notifications older than 30 days --}}
                <form action="{{ route('student.notifications.delete-old') }}" method="POST" 
                      onsubmit="return confirm('Delete notifications older than 30 days? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="days" value="30">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete notifications older than 30 days
                    </button>
                </form>
            </div>
        </details>
    </div>
    @endif
    
    {{-- If no notifications at all --}}
    @if($totalAlerts == 0 && $totalProfileUpdates == 0 && $totalDocuments == 0)
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <p class="text-gray-500 text-lg">No notifications yet</p>
            <p class="text-gray-400 text-sm mt-2">When you have academic alerts or updates, they'll appear here</p>
        </div>
    @endif
</div>
@endsection