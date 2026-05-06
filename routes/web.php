<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\GradeController;
use App\Http\Controllers\Admin\EvaluationController;
use App\Http\Controllers\Admin\RuleController;
use App\Http\Controllers\Admin\DownloadController;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\IncGradeController;
use Illuminate\Http\Request;

// Default login route – show unified login page
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Unified login POST route for both admin and student
use App\Http\Controllers\Auth\LoginController;
Route::post('/login', [LoginController::class, 'login'])->name('unified.login');

// ===== STUDENT GUEST ROUTES =====
Route::prefix('student')->name('student.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Student\StudentAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Student\StudentAuthController::class, 'login'])->name('login.submit');
});

// Admin Guest Routes - Redirect to unified login
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', function() {
        return redirect()->route('login')->with('active_tab', 'admin');
    })->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.submit');
});

// Admin Protected Routes
Route::middleware(['auth:admin', PreventBackHistory::class])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ===== FILTERED AND DISMISSAL ROUTES (MUST BE BEFORE Route::resource) =====
    // Filtered student lists (clickable dashboard cards)
    Route::get('/students/filtered/{type}', [StudentController::class, 'filtered'])->name('students.filtered');
    
    // Dismissal management page
    Route::get('/students/dismissal', [StudentController::class, 'dismissalManagement'])->name('students.dismissal');
    
    // Confirm drop student
    Route::post('/students/{id}/confirm-drop', [StudentController::class, 'confirmDrop'])->name('students.confirm-drop');
    // ============================================================================
    
    // Student routes
    Route::get('/students/bulk/edit', function (Request $request) {
        $controller = app()->make('App\Http\Controllers\Admin\StudentController');
        return $controller->bulkEdit($request);
    })->name('students.bulk-edit');
    Route::post('/students/bulk/update', function (Request $request) {
        $controller = app()->make('App\Http\Controllers\Admin\StudentController');
        return $controller->bulkUpdate($request);
    })->name('students.bulk-update');
    
    // ===== NEW: Alumni route =====
    Route::get('/students/alumni', [StudentController::class, 'alumni'])->name('students.alumni');
    
    Route::resource('students', StudentController::class)->except(['show', 'destroy']);
    Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');
    Route::post('/students/{id}/delete', function ($id) {
        $controller = app()->make('App\Http\Controllers\Admin\StudentController');
        return $controller->destroy($id);
    })->name('students.delete');
    Route::post('/students/import', [StudentController::class, 'import'])->name('students.import');
    Route::post('/students/evaluate-selected', [EvaluationController::class, 'evaluateSelected'])->name('students.evaluate-selected');
    Route::post('/students/{studentId}/add-subject', [GradeController::class, 'addSubject'])->name('students.add-subject');
    Route::post('/students/{studentId}/grades', [GradeController::class, 'store'])->name('grades.store');

    // Grade routes
    Route::post('/grades/import-subject', [GradeController::class, 'importSubjectGrades'])->name('grades.import-subject');
    Route::get('/subjects/by-course/{courseCode}', [GradeController::class, 'getSubjectsByCourse'])->name('admin.subjects.by-course');

    // Evaluation routes
    Route::post('/students/{studentId}/evaluate', [EvaluationController::class, 'evaluate'])->name('evaluate');
    Route::post('/evaluate-all', [EvaluationController::class, 'evaluateAll'])->name('evaluate.all');
    Route::get('/students/{studentId}/evaluations', [EvaluationController::class, 'history'])->name('evaluations.history');
    Route::get('/students/{studentId}/status-breakdown', [EvaluationController::class, 'statusBreakdown'])->name('students.status-breakdown');
    Route::get('/evaluations/{id}', [EvaluationController::class, 'show'])->name('evaluations.show');
    
    // Rule routes
    Route::resource('rules', RuleController::class);
    
    // Download routes
    Route::get('/downloads', [DownloadController::class, 'index'])->name('downloads.index');
    Route::get('/downloads/report', [DownloadController::class, 'download'])->name('downloads.report');
    
    // Course routes
    Route::resource('courses', CourseController::class);
    // READ-ONLY: Get prerequisites for a course
    Route::get('/courses/{course}/prerequisites', [CourseController::class, 'prerequisites'])->name('courses.prerequisites');
    
    // INC Management Routes
    Route::prefix('inc')->name('inc.')->group(function () {
        Route::get('/', [IncGradeController::class, 'index'])->name('index');
        Route::post('/bulk', [IncGradeController::class, 'bulkStore'])->name('bulk-store');
        Route::get('/{id}', [IncGradeController::class, 'show'])->name('show');
        Route::get('/{id}/complete', [IncGradeController::class, 'completeForm'])->name('complete-form');
        Route::post('/{id}/complete', [IncGradeController::class, 'complete'])->name('complete');
        Route::post('/process-expired', [IncGradeController::class, 'processExpired'])->name('process-expired');
        Route::post('/send-reminders', [IncGradeController::class, 'sendReminders'])->name('send-reminders');
        Route::get('/student/{studentId}/summary', [IncGradeController::class, 'studentSummary'])->name('student-summary');
        Route::get('/check-prerequisites/{studentId}/{subjectCode}', [IncGradeController::class, 'checkPrerequisites'])->name('check-prerequisites');
    });
});

// Redirect root to admin login
Route::redirect('/', '/admin/login');

// Profile, notifications, help, contact routes (ADMIN & STUDENT)
require __DIR__.'/profile_features.php';

// ===== STUDENT PROTECTED ROUTES =====
Route::middleware(['auth:student', PreventBackHistory::class])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        // Auth
        Route::post('/logout', [\App\Http\Controllers\Student\StudentAuthController::class, 'logout'])->name('logout');
        
        // Dashboard
        Route::get('/dashboard', [\App\Http\Controllers\Student\StudentPortalController::class, 'index'])->name('dashboard');
        
        // Grades
        //Route::post('/grades', [\App\Http\Controllers\Student\GradeController::class, 'store'])->name('grades.store');
        
        // ===== PROFILE ROUTES =====
        Route::get('/profile', [\App\Http\Controllers\Student\ProfileController::class, 'showProfile'])->name('profile');
        Route::post('/profile/update', [\App\Http\Controllers\Student\ProfileController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/request-edit', [\App\Http\Controllers\Student\ProfileController::class, 'requestProfileEdit'])->name('profile.request_edit');
        
        // ===== NOTIFICATION ROUTES =====
        Route::get('/notifications', [\App\Http\Controllers\Student\ProfileController::class, 'notifications'])->name('notifications');
        Route::post('/notifications/{id}/read', [\App\Http\Controllers\Student\ProfileController::class, 'markAsRead'])->name('notifications.read');
        
        // ===== DELETE NOTIFICATION ROUTES =====
        Route::delete('/notifications/{id}', [\App\Http\Controllers\Student\ProfileController::class, 'deleteNotification'])
            ->name('notifications.delete');
        Route::delete('/notifications/delete-read', [\App\Http\Controllers\Student\ProfileController::class, 'deleteReadNotifications'])
            ->name('notifications.delete-read');
        Route::delete('/notifications/delete-old', [\App\Http\Controllers\Student\ProfileController::class, 'deleteOldNotifications'])
            ->name('notifications.delete-old');
        
        // ===== DOCUMENT REQUEST ROUTES =====
        Route::get('/request-document', [\App\Http\Controllers\Student\ProfileController::class, 'showRequestDocument'])
            ->name('request_document');
        Route::post('/request-document', [\App\Http\Controllers\Student\ProfileController::class, 'requestDocument'])
            ->name('request-document.submit');
        
        // ===== HELP & SUPPORT ROUTES =====
        Route::get('/help', function() {
            return view('student.help');
        })->name('help');
        
        Route::get('/contact', function() {
            return view('student.contact');
        })->name('contact');
    });

// Admin helpers (keep outside student group)
Route::post('/admin/students/{id}/add-subject', [App\Http\Controllers\Admin\StudentController::class, 'addSubject'])
    ->name('admin.students.add-subject');
Route::post('/admin/students/{id}/check-prerequisites', [App\Http\Controllers\Admin\StudentController::class, 'checkPrerequisites'])
    ->name('admin.students.check-prerequisites');