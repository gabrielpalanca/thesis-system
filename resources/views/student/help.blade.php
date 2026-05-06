@extends('layouts.student')
@section('title', 'Help / Support')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Help / Support</h2>
    
    <div class="space-y-4">
        {{-- FAQ 2: Forgot Password --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔐 I forgot my password. What should I do?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Click on "Request Profile Edit" on your profile page. Once approved by admin, you can set a new password. If you're locked out, contact the administrator.</p>
            </div>
        </div>
        
        {{-- FAQ 3: Change Password --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔄 Can I change my password?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Yes. Go to My Profile → Request Profile Edit. Once your request is approved by admin, you can update your password in the profile edit form.</p>
            </div>
        </div>
        
        {{-- FAQ 7: Numeric Equivalents --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📊 What do the numeric equivalents mean (1.0, 1.75, 2.5, etc.)?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>The grading scale is:</p>
                <ul class="list-disc list-inside mt-2 space-y-1">
                    <li>97-100% → 1.0 (Excellent)</li>
                    <li>94-96% → 1.25</li>
                    <li>91-93% → 1.50</li>
                    <li>88-90% → 1.75</li>
                    <li>85-87% → 2.00 (Good)</li>
                    <li>82-84% → 2.25</li>
                    <li>79-81% → 2.50</li>
                    <li>76-78% → 2.75</li>
                    <li>75% → 3.00 (Passing)</li>
                    <li>Below 75% → 5.00 (Failed)</li>
                </ul>
            </div>
        </div>
        
        {{-- FAQ 8: INC Grade --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>❓ Why is my grade showing as "INC"?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>"INC" means Incomplete. This means you have missing requirements for the subject. Contact your instructor immediately to complete the requirements and have your grade updated.</p>
            </div>
        </div>
        
        {{-- FAQ 10: Wrong Grade --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⚠️ What should I do if I see a wrong grade?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>If you believe there's an error in your grade, contact your instructor or subject professor first. If the issue persists, proceed to the Dean's Office for assistance.</p>
            </div>
        </div>
        
        {{-- FAQ 12: How to Request Document --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📄 How do I request a document?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Go to My Profile → Click "Request Document" → Select Academic Year/Semester → Click "Send Request". You'll receive a confirmation notification once submitted.</p>
            </div>
        </div>
        
        {{-- FAQ 13: Processing Time --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⏱️ How long does it take to process a document request?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Document requests are typically processed within 2-3 business days. You'll receive a notification once your document is ready for claiming.</p>
            </div>
        </div>
        
        {{-- FAQ 14: Document Approval Status --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✅ How do I know if my document request is approved?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>You'll receive a notification in your Notifications tab. Once approved, proceed to the Dean's Office to claim your document.</p>
            </div>
        </div>
        
        {{-- FAQ 15: Previous Semesters --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📅 Can I request documents for previous semesters?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Yes, you can select any academic year and semester from the dropdown menu when requesting documents.</p>
            </div>
        </div>
        
        {{-- FAQ 16: Update Profile --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✏️ How do I update my profile information?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Click "Request Profile Edit" on your profile page. Admin will review your request. Once approved, you'll see a form to update your email and password.</p>
            </div>
        </div>
        
        {{-- FAQ 19: Profile Edit Approval --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>✅ How do I know if my profile edit request is approved?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>You'll receive a notification in your Notifications tab. The profile edit form will then appear on your profile page.</p>
            </div>
        </div>
        
        {{-- FAQ 23: Conditional Proceed --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>⚠️ What does "Conditional Proceed" mean?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>You can proceed to the next level but with conditions, usually meaning you have failed subjects that need to be retaken or requirements that need to be completed.</p>
            </div>
        </div>
        
        {{-- FAQ 25: Failing Grades --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>📉 What should I do if I have failing grades?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>Consult with your academic advisor immediately. They can help you create a plan to improve your grades. You may also need to retake failed subjects.</p>
            </div>
        </div>
        
        {{-- FAQ 26: Retake Subjects --}}
        <div class="border rounded-lg overflow-hidden">
            <button class="w-full text-left px-4 py-3 bg-gray-50 hover:bg-gray-100 font-semibold flex justify-between items-center" onclick="toggleFAQ(this)">
                <span>🔄 How do I know if I need to retake a subject?</span>
                <span class="text-lg">▼</span>
            </button>
            <div class="px-4 py-3 border-t hidden">
                <p>You'll receive an academic alert notification if you have subjects that need to be retaken. Failed subjects (grades below 75 or 5.0) must be retaken.</p>
            </div>
        </div>
    </div>
    
    {{-- Contact Support Card --}}
    <div class="mt-8 bg-blue-50 p-6 rounded-lg border border-blue-200">
        <h3 class="text-xl font-semibold mb-2 text-blue-800">Still need help?</h3>
        <p class="text-blue-700 mb-4">If you couldn't find your answer here, please contact the administrator or proceed to the Dean's Office.</p>
        <a href="{{ route('student.contact') }}" class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
            Contact Support
        </a>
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

<style>
.faq-enter {
    transition: all 0.3s ease;
}
</style>
@endsection