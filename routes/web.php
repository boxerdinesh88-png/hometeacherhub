<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ---- Public website (hometeacherhub.com) ----
Route::get('/', [PublicController::class, 'landing'])->name('home');
Route::get('/payonline', [PublicController::class, 'payOnline'])->name('payonline');
Route::get('/teachers', [PublicController::class, 'teachersSearch'])->name('teachers.search');
Route::post('/payonline', [PublicController::class, 'payOnlineStore'])->name('payonline.store');
Route::get('/forms', [PublicController::class, 'enquiryForm'])->name('forms');
Route::post('/forms', [PublicController::class, 'enquiryStore'])->name('forms.store');
Route::get('/tutor-register', [PublicController::class, 'tutorForm'])->name('tutor.register');
Route::post('/tutor-register', [PublicController::class, 'tutorStore'])->name('tutor.store');

// ---- Auth ----
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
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
    Route::get('/fees', [TeacherController::class, 'fees'])->name('fees');
    Route::get('/settings', [TeacherController::class, 'settings'])->name('settings');
    Route::post('/settings', [TeacherController::class, 'updateSettings'])->name('settings.update');
});

// ---- Admin CRM (admin.hometeacherhub.com) ----
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/teachers', [AdminController::class, 'teachers'])->name('teachers');
    Route::get('/teachers/{teacher}/edit', [AdminController::class, 'editTeacher'])->name('teachers.edit');
    Route::get('/documents/{document}', [AdminController::class, 'downloadDocument'])->name('documents.download');
    Route::put('/teachers/{teacher}', [AdminController::class, 'updateTeacher'])->name('teachers.update');

    Route::get('/enquiries', [AdminController::class, 'enquiries'])->name('enquiries');
    Route::get('/enquiries/create', [AdminController::class, 'enquiryCreate'])->name('enquiries.create');
    Route::post('/enquiries', [AdminController::class, 'enquiryStore'])->name('enquiries.store');
    Route::get('/enquiries/{enquiry}/edit', [AdminController::class, 'enquiryEdit'])->name('enquiries.edit');
    Route::put('/enquiries/{enquiry}', [AdminController::class, 'enquiryUpdate'])->name('enquiries.update');
    Route::delete('/enquiries/{enquiry}', [AdminController::class, 'enquiryDestroy'])->name('enquiries.destroy');

    Route::get('/transactions', [AdminController::class, 'transactions'])->name('transactions');
    Route::post('/transactions/{transaction}/approve', [AdminController::class, 'approve'])->name('transactions.approve');

    Route::get('/plans', [AdminController::class, 'plans'])->name('plans');
    Route::put('/plans/{plan}', [AdminController::class, 'updatePlan'])->name('plans.update');
});
