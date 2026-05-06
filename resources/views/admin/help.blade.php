@extends('layouts.admin')
@section('title', 'Help / Support')
@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Help / Support</h2>
    
    <div class="space-y-4">
        {{-- FAQ 1: Add New Student --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>👤 How do I add a new student?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Click <strong>"Add New Student"</strong> → Fill in the required information (Student No., Name, Course, Year, etc.) → Click <strong>"Save"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 2: Edit Student Information --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✏️ How do I edit student information?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Edit"</strong> → Update the information → Click <strong>"Update"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 3: Bulk Update Students --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📦 How do I bulk update student records?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Click <strong>"Bulk Edit"</strong> → Select students using checkboxes → Choose the field to update → Enter the new value → Click <strong>"Update Selected"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 5: Change Student Course/Year --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔄 How do I change a student's course or year level?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Edit"</strong> → Update the Course Code or Year Level dropdown → Click <strong>"Update"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 6: Deactivate/Archive Student --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📦 How do I deactivate or archive a student account?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Edit"</strong> → Change Status to <strong>"Inactive"</strong> or <strong>"Archived"</strong> → Click <strong>"Update"</strong>. The student will no longer appear in active lists.</p>
            </div>
        </div>
        
        {{-- FAQ 7: Add New Course --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📚 How do I add a new course?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Courses</strong> → Click <strong>"Add New Course"</strong> → Enter Course Code, Course Name, Total Units, Duration → Click <strong>"Save"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 11: Input Grades --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📝 How do I input grades for students?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Click on a student → Go to <strong>Grades</strong> tab → Select Academic Year/Semester → Enter grades for each subject → Click <strong>"Save Grades"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 12: Import Grades in Bulk --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📊 Can I import grades in bulk?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Yes. Go to <strong>Students</strong> → Click <strong>"Import Grades"</strong> → Download the template → Fill in student grades → Upload the file → Click <strong>"Import"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 13: Correct Mistaken Grade --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✏️ How do I correct a mistakenly entered grade?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Grades"</strong> → Find the subject → Edit the grade directly → Click <strong>"Update"</strong>. The system will log the change.</p>
            </div>
        </div>
        
        {{-- FAQ 15: Evaluate Single Student --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔍 How do I run an evaluation for a single student?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Evaluate"</strong> → The system will check rules and display results immediately.</p>
            </div>
        </div>
        
        {{-- FAQ 16: Evaluate All Students --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>👥 How do I run evaluations for all students?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Dashboard</strong> or <strong>Students</strong> → Click <strong>"Evaluate All"</strong> → The system will process all students and show summary results.</p>
            </div>
        </div>
        
        {{-- FAQ 18: View Evaluation History --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📋 How do I view evaluation history?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Students</strong> → Find the student → Click <strong>"Evaluation History"</strong> to see all past evaluations with dates and results.</p>
            </div>
        </div>
        
        {{-- FAQ 19: Create Academic Rule --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⚙️ How do I create a new academic rule?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Academic Rules</strong> → Click <strong>"Add New Rule"</strong> → Define rule conditions (e.g., minimum GPA, passing grade) → Set action (Allow, Block, Warning) → Click <strong>"Save"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 23: Approve Profile Edit Requests --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✅ How do I approve student profile edit requests?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Notifications</strong> → Find pending profile edit requests → Click <strong>"Approve"</strong> → Student will be notified and can now edit their profile.</p>
            </div>
        </div>
        
        {{-- FAQ 24: Reject Student Request --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>❌ How do I reject a student request?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Notifications</strong> → Find pending request → Click <strong>"Reject"</strong> → Student will be notified that their request was rejected.</p>
            </div>
        </div>
        
        {{-- FAQ 25: View All Pending Requests --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⏳ How do I view all pending requests?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Notifications</strong> → All pending requests are highlighted with a yellow border and "Pending" status. You can filter by type if needed.</p>
            </div>
        </div>
        
        {{-- FAQ 27: Process Document Requests --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📄 How do I process student document requests?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>Notifications</strong> → Find document request → Review details → Once document is ready, you can mark as <strong>"Processed"</strong> or notify student to claim.</p>
            </div>
        </div>
        
        {{-- FAQ 33: Update Admin Profile --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>👤 How do I update my admin profile?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Click on your name in the top right corner → Select <strong>"My Profile"</strong> → Update your email → Click <strong>"Update Profile"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 34: Change Admin Password --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔐 How do I change my admin password?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to <strong>My Profile</strong> → Scroll to <strong>"Update Password"</strong> section → Enter new password and confirm → Click <strong>"Update Profile"</strong>.</p>
            </div>
        </div>
        
        {{-- FAQ 39: Encounter Error --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⚠️ What should I do if I encounter an error?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>1. Note the error message<br>2. Take a screenshot if possible<br>3. Try refreshing the page<br>4. If problem persists, contact IT Support with details of what you were doing when the error occurred.</p>
            </div>
        </div>
        
        {{-- FAQ 40: Contact IT Support --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📞 How do I contact IT Support?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>You can contact IT Support through:<br>
                • Email: <strong>itsupport@shc.edu.ph</strong><br>
                • Phone: <strong>(02) 1234-5678 loc. 101</strong><br>
                • Visit: <strong>IT Office, Room 101</strong><br>
                • Click the <strong>"Contact Support"</strong> link in the dropdown menu.</p>
            </div>
        </div>
    </div>
    
    {{-- Quick Contact Card --}}
    <div class="mt-8 bg-blue-50 p-6 rounded-lg border border-blue-200">
        <h3 class="text-xl font-semibold mb-2 text-blue-800">Need immediate assistance?</h3>
        <p class="text-blue-700 mb-4">Contact IT Support directly for urgent issues.</p>
        <div class="flex space-x-4">
            <a href="mailto:itsupport@shc.edu.ph" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Email IT Support
            </a>
            <a href="{{ route('admin.contact') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                Contact Page
            </a>
        </div>
    </div>
</div>

<script>
function toggleFAQ(button) {
    const content = button.nextElementSibling;
    const arrow = button.querySelector('span:last-child');
    
    if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        arrow.textContent = '▲';
    } else {
        content.classList.add('hidden');
        arrow.textContent = '▼';
    }
}
</script>
@endsection