<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ---- Public website (hometeacherhub.com) ----
Route::get('/', [PublicController::class, 'landing'])->name('home');
Route::get('/payonline', [PublicController::class, 'payOnline'])->name('payonline');
Route::get('/teachers', [PublicController::class, 'teachersSearch'])->name('teachers.search');
Route::get('/teachers/{teacher}', [PublicController::class, 'teacherProfile'])->whereNumber('teacher')->name('teachers.show');
Route::get('/students', [PublicController::class, 'students'])->name('students');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::view('/about', 'public.about')->name('about');
Route::view('/testimonials', 'public.testimonials')->name('testimonials');
Route::view('/sitemap', 'public.sitemap')->name('sitemap');
foreach (['privacy', 'terms', 'refund'] as $slug) {
    Route::get("/$slug", [PublicController::class, 'policy'])->defaults('slug', $slug)->name($slug);
}
Route::get('/policies/{slug}', [PublicController::class, 'policy'])->name('policy');
Route::redirect('/tutor_register', '/tutor-register', 301); // address used on the old site

// Forms anyone can post: limited per visitor, because each one stores data or sends email.
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/payonline', [PublicController::class, 'payOnlineStore'])->name('payonline.store');
    Route::post('/forms', [PublicController::class, 'enquiryStore'])->name('forms.store');
    Route::post('/tutor-register', [PublicController::class, 'tutorStore'])->name('tutor.store');
    Route::post('/contact', [PublicController::class, 'contactStore'])->name('contact.store');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});
Route::get('/forms', [PublicController::class, 'enquiryForm'])->name('forms');
Route::get('/tutor-register', [PublicController::class, 'tutorForm'])->name('tutor.register');

// ---- Auth ----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
Route::get('/reset-password/{token}', [AuthController::class, 'showReset'])->name('password.reset');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- Teacher app (teachers.hometeacherhub.com) ----
Route::middleware('auth')->prefix('app')->name('teacher.')->group(function () {
    Route::get('/', [TeacherController::class, 'dashboard'])->name('dashboard');
    Route::get('/leads', [TeacherController::class, 'leads'])->name('leads');
    Route::post('/leads/{enquiry}/unlock', [TeacherController::class, 'unlock'])->name('unlock');
    Route::get('/applied', [TeacherController::class, 'applied'])->name('applied');
    Route::get('/plans', [TeacherController::class, 'plans'])->name('plans');
    Route::post('/plans/{plan}', [TeacherController::class, 'choosePlan'])->name('plans.choose');
    Route::get('/invoices', [TeacherController::class, 'invoices'])->name('invoices');
    Route::get('/invoices/{id}', [TeacherController::class, 'invoice'])->name('invoice');
    Route::get('/fees', [TeacherController::class, 'fees'])->name('fees');
    Route::get('/settings', [TeacherController::class, 'settings'])->name('settings');
    Route::post('/settings', [TeacherController::class, 'updateSettings'])->name('settings.update');
});

// ---- Admin CRM (admin.hometeacherhub.com) ----
// "->can('teachers.list')" checks the staff member's role, see config/permissions.php.
Route::middleware(['auth', 'can:staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/recent-logins', [ClientController::class, 'recentLogins'])->name('logins')->can('recent_logins.list');
    Route::get('/my-clients', [ClientController::class, 'mine'])->name('clients.mine')->can('my_clients.list');
    Route::get('/previous-clients', [ClientController::class, 'previous'])->name('clients.previous')->can('previous_clients.list');
    Route::get('/active-clients', [ClientController::class, 'active'])->name('clients.active')->can('active_clients.list');

    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers')->can('teachers.list');
    Route::get('/teachers/create', [AdminController::class, 'createTeacher'])->name('teachers.create')->can('teachers.create');
    Route::post('/teachers', [AdminController::class, 'storeTeacher'])->name('teachers.store')->can('teachers.create');
    Route::get('/teachers/{teacher}/edit', [AdminController::class, 'editTeacher'])->name('teachers.edit')->can('teachers.view');
    Route::put('/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('teachers.update')->can('teachers.edit');
    Route::get('/teachers/{teacher}/class-subjects', [AdminController::class, 'classSubjects'])->name('teachers.subjects')->can('teachers.edit');
    Route::put('/teachers/{teacher}/class-subjects', [AdminController::class, 'updateClassSubjects'])->name('teachers.subjects.update')->can('teachers.edit');
    Route::get('/teachers/{teacher}/enquiry-logs', [AdminController::class, 'enquiryLogs'])->name('teachers.enquiries')->can('teachers.view');
    Route::get('/teachers/{teacher}/change-password', [AdminController::class, 'editPassword'])->name('teachers.password')->can('teachers.edit');
    Route::put('/teachers/{teacher}/change-password', [AdminController::class, 'updatePassword'])->name('teachers.password.update')->can('teachers.edit');
    Route::get('/documents/{document}', [AdminController::class, 'downloadDocument'])->name('documents.download')->can('admin');

    Route::get('/teachers/{teacher}/follow-ups', [ClientController::class, 'followUps'])->name('followups')->can('teachers.view');
    Route::post('/teachers/{teacher}/follow-ups', [ClientController::class, 'storeFollowUp'])->name('followups.store')->can('my_clients.create');
    Route::put('/follow-ups/{followUp}', [ClientController::class, 'updateFollowUp'])->name('followups.update')->can('my_clients.edit');
    Route::delete('/follow-ups/{followUp}', [ClientController::class, 'destroyFollowUp'])->name('followups.destroy')->can('my_clients.delete');
    Route::post('/teachers/{teacher}/send-plan', [ClientController::class, 'sendPlan'])->name('teachers.send-plan')->can('my_clients.create');
    Route::post('/teachers/{teacher}/send-enquiry', [ClientController::class, 'sendEnquiry'])->name('teachers.send-enquiry')->can('my_clients.create');

    Route::get('/teachers/{teacher}/transactions', [AdminController::class, 'teacherTransactions'])->name('teachers.transactions')->can('transactions.list');
    Route::get('/teachers/{teacher}/transactions/create', [AdminController::class, 'createTransaction'])->name('teachers.transactions.create')->can('transactions.create');
    Route::post('/teachers/{teacher}/transactions', [AdminController::class, 'storeTransaction'])->name('teachers.transactions.store')->can('transactions.create');
    Route::put('/transactions/{transaction}/assign', [AdminController::class, 'assignTransaction'])->name('transactions.assign')->can('transactions.edit');

    Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('enquiries')->can('enquiries.list');
    Route::get('/enquiries/previous', [AdminController::class, 'previousEnquiries'])->name('enquiries.previous')->can('enquiries.list');
    Route::get('/enquiries/create', [AdminController::class, 'enquiryCreate'])->name('enquiries.create')->can('enquiries.create');
    Route::post('/enquiries', [AdminController::class, 'enquiryStore'])->name('enquiries.store')->can('enquiries.create');
    Route::get('/enquiries/{enquiry}/edit', [AdminController::class, 'enquiryEdit'])->name('enquiries.edit')->can('enquiries.view');
    Route::put('/enquiries/{enquiry}', [AdminController::class, 'enquiryUpdate'])->name('enquiries.update')->can('enquiries.edit');
    Route::post('/enquiries/{enquiry}/close', [AdminController::class, 'enquiryClose'])->name('enquiries.close')->can('enquiries.edit');
    Route::post('/enquiries/{enquiry}/repost', [AdminController::class, 'enquiryRepost'])->name('enquiries.repost')->can('enquiries.edit');
    Route::delete('/enquiries/{enquiry}', [AdminController::class, 'enquiryDestroy'])->name('enquiries.destroy')->can('enquiries.delete');

    Route::get('/staff', [StaffController::class, 'index'])->name('staff')->can('staff.list');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create')->can('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store')->can('staff.create');
    Route::get('/staff/{user}', [StaffController::class, 'show'])->name('staff.show')->can('staff.view')->withTrashed();
    Route::get('/staff/{user}/edit', [StaffController::class, 'edit'])->name('staff.edit')->can('staff.edit');
    Route::put('/staff/{user}', [StaffController::class, 'update'])->name('staff.update')->can('staff.edit');
    Route::put('/staff/{user}/status', [StaffController::class, 'updateStatus'])->name('staff.status')->can('staff.edit');
    Route::get('/staff/{user}/change-password', [StaffController::class, 'editPassword'])->name('staff.password')->can('staff.edit');
    Route::put('/staff/{user}/change-password', [StaffController::class, 'updatePassword'])->name('staff.password.update')->can('staff.edit');
    Route::delete('/staff/{user}', [StaffController::class, 'destroy'])->name('staff.destroy')->can('staff.delete');
    Route::post('/staff/{user}/restore', [StaffController::class, 'restore'])->name('staff.restore')->can('staff.delete')->withTrashed();

    Route::get('/roles', [StaffController::class, 'roles'])->name('roles')->can('staff.list');
    Route::get('/roles/create', [StaffController::class, 'createRole'])->name('roles.create')->can('staff.create');
    Route::post('/roles', [StaffController::class, 'storeRole'])->name('roles.store')->can('staff.create');
    Route::get('/roles/{role}', [StaffController::class, 'showRole'])->name('roles.show')->can('staff.view');
    Route::get('/roles/{role}/edit', [StaffController::class, 'editRole'])->name('roles.edit')->can('staff.edit');
    Route::put('/roles/{role}', [StaffController::class, 'updateRole'])->name('roles.update')->can('staff.edit');
    Route::delete('/roles/{role}', [StaffController::class, 'destroyRole'])->name('roles.destroy')->can('staff.delete');

    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions')->can('transactions.list');
    Route::get('/payment-verification', [AdminController::class, 'verification'])->name('verification')->can('payment_verification.list');
    Route::get('/payment-verification/{transaction}/edit', [AdminController::class, 'editTransaction'])->name('verification.edit')->can('payment_verification.view');
    Route::put('/payment-verification/{transaction}', [AdminController::class, 'updateTransaction'])->name('verification.update')->can('payment_verification.edit');
    Route::post('/transactions/{transaction}/approve', [AdminController::class, 'approve'])->name('transactions.approve')->can('payment_verification.edit');
    Route::post('/transactions/{transaction}/reject', [AdminController::class, 'reject'])->name('transactions.reject')->can('payment_verification.edit');

    Route::middleware('can:admin')->group(function () {
        Route::get('/messages', [AdminController::class, 'inbox'])->name('inbox');
        Route::get('/plans', [AdminController::class, 'plans'])->name('plans');
        Route::put('/plans/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');
    });
});
