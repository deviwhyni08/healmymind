<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\ConsultController;
use App\Http\Controllers\MindfulnessController;
use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;


// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Kesehatan Mental (Article page)
Route::get('/kesehatan-mental', function () {
    return view('artikel');
})->name('kesehatan-mental');

// Authentication
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registrasi Psikolog
Route::get('/register/psychologist', [AuthController::class, 'showPsychologistRegister'])->name('register.psychologist');
Route::post('/register/psychologist', [AuthController::class, 'registerPsychologist']);

// Consultation
Route::get('/consult', [ConsultController::class, 'index'])->name('consult.index');
Route::post('/consult/send', [ConsultController::class, 'store'])->name('consult.store');
Route::get('/consult/terapi', [ConsultController::class, 'terapi'])->name('consult.terapi');

// Mindfulness
Route::get('/mindfulness', [MindfulnessController::class, 'index'])->name('mindfulness.index');
Route::post('/mindfulness/register', [MindfulnessController::class, 'register'])->name('mindfulness.register');

// Services
Route::get('/services', function () {
    return view('services');
})->name('services');

// Halaman daftar tes psikologi
Route::get('/test', [TestController::class, 'index'])->name('test.index');
Route::get('/test/terapi', [TestController::class, 'terapi'])->name('test.terapi');

// Artikel
Route::get('/artikel', [ArtikelController::class, 'index'])->name('artikel.index');

// ==================== ROUTES SETELAH LOGIN ====================

Route::middleware(['auth'])->group(function () {
    // Dashboard utama - redirect berdasarkan role
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    
    // Admin only routes dengan middleware role
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/psychologists', [AdminController::class, 'psychologists'])->name('psychologists');
        Route::get('/psychologists/pending', [AdminController::class, 'pendingPsychologists'])->name('psychologists.pending');
        Route::post('/psychologists/{id}/verify', [AdminController::class, 'verifyPsychologist'])->name('psychologists.verify');
        Route::post('/psychologists/{id}/reject', [AdminController::class, 'rejectPsychologist'])->name('psychologists.reject');
        Route::get('/appointments', [AdminController::class, 'appointments'])->name('appointments');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    });
    
    // Psychologist only routes dengan middleware role
    Route::middleware(['role:psychologist'])->prefix('psychologist')->name('psychologist.')->group(function () {
        Route::get('/dashboard', function () {
            return view('psychologist.dashboard', ['user' => Auth::user()]);
        })->name('dashboard');
        
        Route::get('/profile', function () {
            return view('psychologist.profile', ['user' => Auth::user()]);
        })->name('profile');
        
        Route::get('/appointments', function () {
            return view('psychologist.appointments', ['user' => Auth::user()]);
        })->name('appointments');
        
        Route::get('/schedule', function () {
            return view('psychologist.schedule', ['user' => Auth::user()]);
        })->name('schedule');
    });
    
    // User only routes dengan middleware role
    Route::middleware(['role:user'])->prefix('user')->name('user.')->group(function () {

        Route::get('/dashboard', function () {
            return view('home', ['user' => Auth::user()]);
        })->name('dashboard');

        Route::get('/profile', function () {
            return view('home', ['user' => Auth::user()]);
        })->name('profile');

        Route::get('/appointments', function () {
            return view('home', ['user' => Auth::user()]);
        })->name('appointments');

        Route::get('/history', function () {
            return view('home', ['user' => Auth::user()]);
        })->name('history');

    });
    
});
// 404 Fallback
Route::fallback(function () {
    return view('errors.404');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/chat/{bookingId}', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/{bookingId}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/{bookingId}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
});
Route::middleware(['auth'])->group(function () {
    Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store');
    Route::post('/chat/{bookingId}/send', [ChatController::class, 'send'])->name('chat.send');
    Route::post('/booking/store', [BookingController::class, 'store']);
    Route::get('/chat/{bookingId}/messages', [ChatController::class, 'getMessages'])->name('chat.messages');
});
Route::get('/consult/livechat', function () {
    return view('consult.livechat');
})->name('consult.livechat');
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
});