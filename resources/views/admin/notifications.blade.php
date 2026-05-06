@extends('layouts.admin')
@section('title', 'Notifications')
@section('content')
<div class="max-w-6xl mx-auto">
    {{-- Header with Stats --}}
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800">Notifications</h2>
        <div class="flex space-x-2">
            <span class="bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                </svg>
                {{ $notifications->where('type', 'document_request')->count() }} Document Requests
            </span>
            <span class="bg-purple-100 text-purple-800 text-sm font-medium px-3 py-1 rounded-full flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                {{ $notifications->where('type', 'profile_edit_request')->count() }} Profile Requests
            </span>
        </div>
    </div>
    
    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
    
    {{-- Error Message --}}
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded-r-lg shadow-sm flex items-center justify-between" role="alert">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif
    
    @php
        use Carbon\Carbon;
        
        // Get parameters for showing all
        $showAllDocuments = request()->get('documents') === 'all';
        $showAllProfiles = request()->get('profiles') === 'all';
        
        // Separate notifications by type
        $documentRequests = collect();
        $profileRequests = collect();
        
        foreach($notifications as $note) {
            if ($note->type == 'document_request') {
                $documentRequests->push($note);
            } elseif ($note->type == 'profile_edit_request') {
                $profileRequests->push($note);
            }
        }
        
        // Sort by created_at descending (newest first)
        $documentRequests = $documentRequests->sortByDesc('created_at');
        $profileRequests = $profileRequests->sortByDesc('created_at');
        
        // Get counts
        $totalDocuments = $documentRequests->count();
        $totalProfiles = $profileRequests->count();
        
        // Get displayed notifications (show 5 by default)
        $displayDocuments = $showAllDocuments ? $documentRequests : $documentRequests->take(5);
        $displayProfiles = $showAllProfiles ? $profileRequests : $profileRequests->take(5);
        
        $hasMoreDocuments = $totalDocuments > 5;
        $hasMoreProfiles = $totalProfiles > 5;
    @endphp
    
    {{-- Document Requests Section --}}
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
            <div class="flex items-center space-x-3">
                @if($hasMoreDocuments)
                    <a href="{{ $showAllDocuments ? route('admin.notifications') : route('admin.notifications', ['documents' => 'all']) }}" 
                       class="text-sm text-blue-600 hover:text-blue-800 font-medium flex items-center">
                        {{ $showAllDocuments ? 'Show Recent' : 'See All (' . $totalDocuments . ')' }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endif
                
                {{-- Bulk Delete for Document Requests --}}
                <form action="{{ route('admin.notifications.delete-old') }}" method="POST" 
                      onsubmit="return confirm('Delete all document requests older than 15 days? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="type" value="document_request">
                    <input type="hidden" name="days" value="15">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete older than 15 days
                    </button>
                </form>
            </div>
        </div>
        
        <div class="p-6">
            @if($displayDocuments->isNotEmpty())
                <div class="space-y-3">
                    @foreach($displayDocuments as $notification)
                        <div class="bg-gray-50 hover:bg-gray-100 p-4 rounded-lg border border-gray-200 transition-all duration-200 relative group">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="text-gray-800 font-medium">{{ $notification->message }}</p>
                                    <div class="flex items-center mt-2 space-x-3">
                                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            Document
                                        </span>
                                        <span class="text-xs text-gray-500 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ Carbon::parse($notification->created_at)->format('M d, Y - h:i A') }}
                                        </span>
                                        @if(isset($notification->status) && $notification->status)
                                        <span class="text-xs bg-{{ $notification->status == 'pending' ? 'yellow' : ($notification->status == 'approved' ? 'green' : 'gray') }}-100 text-{{ $notification->status == 'pending' ? 'yellow' : ($notification->status == 'approved' ? 'green' : 'gray') }}-800 px-2 py-1 rounded">
                                            Status: {{ ucfirst($notification->status) }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                                
                                {{-- Delete Button --}}
                                <form action="{{ route('admin.notifications.delete', $notification->id) }}" 
                                      method="POST" 
                                      class="opacity-0 group-hover:opacity-100 transition-opacity"
                                      onsubmit="return confirm('Delete this notification?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 bg-white rounded-full p-1 shadow-sm hover:shadow-md transition-all" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            Showing 5 of {{ $totalDocuments }} document requests.
                            <a href="{{ route('admin.notifications', ['documents' => 'all']) }}" class="text-blue-600 hover:underline font-medium ml-1">See all</a>
                        </p>
                    </div>
                @endif
            @else
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="text-gray-500">No document requests yet.</p>
                </div>
            @endif
        </div>
    </div>
    
    {{-- Profile Edit Requests Section --}}
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 px-6 py-4 border-b border-purple-200 flex justify-between items-center">
            <div class="flex items-center">
                <div class="bg-purple-500 rounded-lg p-2 mr-3">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800">Profile Edit Requests</h3>
                <span class="ml-3 bg-purple-200 text-purple-800 text-sm font-medium px-2.5 py-0.5 rounded-full">{{ $totalProfiles }}</span>
            </div>
            <div class="flex items-center space-x-3">
                @if($hasMoreProfiles)
                    <a href="{{ $showAllProfiles ? route('admin.notifications') : route('admin.notifications', ['profiles' => 'all']) }}" 
                       class="text-sm text-purple-600 hover:text-purple-800 font-medium flex items-center">
                        {{ $showAllProfiles ? 'Show Recent' : 'See All (' . $totalProfiles . ')' }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                @endif
                
                {{-- Bulk Delete for Profile Requests --}}
                <form action="{{ route('admin.notifications.delete-old') }}" method="POST" 
                      onsubmit="return confirm('Delete all profile edit requests older than 15 days? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="type" value="profile_edit_request">
                    <input type="hidden" name="days" value="15">
                    <button type="submit" class="text-sm text-red-600 hover:text-red-800 font-medium flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        Delete older than 15 days
                    </button>
                </form>
            </div>
        </div>
        
        <div class="p-6">
            @if($displayProfiles->isNotEmpty())
                <div class="space-y-4">
                    @foreach($displayProfiles as $notification)
                        @php
                            $statusColor = 'gray';
                            $statusBg = 'bg-gray-100';
                            $statusText = $notification->status ?? 'pending';
                            $statusIcon = '';
                            
                            if ($statusText == 'approved') {
                                $statusColor = 'green';
                                $statusBg = 'bg-green-100';
                                $statusIcon = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>';
                            } elseif ($statusText == 'rejected') {
                                $statusColor = 'red';
                                $statusBg = 'bg-red-100';
                                $statusIcon = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>';
                            } elseif ($statusText == 'pending') {
                                $statusColor = 'yellow';
                                $statusBg = 'bg-yellow-100';
                                $statusIcon = '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>';
                            }
                        @endphp
                        
                        <div class="bg-gray-50 hover:bg-gray-100 p-4 rounded-lg border border-gray-200 transition-all duration-200 relative group
                                    {{ $statusText == 'pending' ? 'border-l-4 border-l-yellow-500' : '' }}
                                    {{ $statusText == 'approved' ? 'border-l-4 border-l-green-500' : '' }}
                                    {{ $statusText == 'rejected' ? 'border-l-4 border-l-red-500' : '' }}">
                            
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <p class="text-gray-800 font-medium">{{ $notification->message }}</p>
                                    <div class="flex items-center mt-2 space-x-3">
                                        <span class="{{ $statusBg }} text-{{ $statusColor }}-800 text-xs font-semibold px-2 py-1 rounded flex items-center">
                                            {!! $statusIcon !!}
                                            {{ ucfirst($statusText) }}
                                        </span>
                                        <span class="text-xs text-gray-500 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ Carbon::parse($notification->created_at)->format('M d, Y - h:i A') }}
                                        </span>
                                    </div>
                                    
                                    {{-- Approve/Reject buttons for pending requests --}}
                                    @if($statusText == 'pending')
                                        <div class="mt-3 flex space-x-2">
                                            <form method="POST" action="{{ route('admin.notifications.approve', $notification->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-green-500 hover:bg-green-600 text-white text-xs font-semibold py-1.5 px-3 rounded-lg transition-colors duration-200 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                    Approve
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.notifications.reject', $notification->id) }}" class="inline">
                                                @csrf
                                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white text-xs font-semibold py-1.5 px-3 rounded-lg transition-colors duration-200 flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                
                                {{-- Delete Button --}}
                                <form action="{{ route('admin.notifications.delete', $notification->id) }}" 
                                      method="POST" 
                                      class="opacity-0 group-hover:opacity-100 transition-opacity"
                                      onsubmit="return confirm('Delete this notification?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 bg-white rounded-full p-1 shadow-sm hover:shadow-md transition-all" title="Delete">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            Showing 5 of {{ $totalProfiles }} profile edit requests.
                            <a href="{{ route('admin.notifications', ['profiles' => 'all']) }}" class="text-purple-600 hover:underline font-medium ml-1">See all</a>
                        </p>
                    </div>
                @endif
            @else
                <div class="text-center py-8">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <p class="text-gray-500">No profile edit requests yet.</p>
                </div>
            @endif
        </div>
    </div>
    
    {{-- If no notifications at all --}}
    @if($notifications->count() == 0)
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
        </svg>
        <p class="text-gray-500 text-lg">No notifications yet</p>
        <p class="text-gray-400 text-sm mt-2">When students request documents or profile edits, they'll appear here</p>
    </div>
    @endif
</div>
@endsection