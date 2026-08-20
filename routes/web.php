<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/notifications/read', function() {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.read');

    
    Route::prefix('candidate')->name('candidate.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\CandidateController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [\App\Http\Controllers\CandidateController::class, 'profile'])->name('profile');
        Route::post('/profile', [\App\Http\Controllers\CandidateController::class, 'updateProfile'])->name('profile.update');
        Route::get('/jobs', [\App\Http\Controllers\CandidateController::class, 'jobs'])->name('jobs.index');
        Route::get('/jobs/{job}', [\App\Http\Controllers\CandidateController::class, 'showJob'])->name('jobs.show');
        Route::post('/jobs/{job}/apply', [\App\Http\Controllers\CandidateController::class, 'apply'])->name('jobs.apply');
        Route::get('/applications', [\App\Http\Controllers\CandidateController::class, 'applications'])->name('applications');
        Route::delete('/applications/{application}', [\App\Http\Controllers\CandidateController::class, 'cancelApplication'])->name('applications.cancel');
    });

    Route::post('/chatbot/ask', [App\Http\Controllers\ChatbotController::class, 'ask'])->name('chatbot.ask');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/candidates', [\App\Http\Controllers\AdminController::class, 'candidates'])->name('candidates.index');
    Route::get('/applications', [\App\Http\Controllers\AdminController::class, 'applications'])->name('applications.index');
    Route::post('/applications/{application}', [\App\Http\Controllers\AdminController::class, 'updateApplicationStatus'])->name('applications.update');
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('jobs', \App\Http\Controllers\JobController::class);
});
