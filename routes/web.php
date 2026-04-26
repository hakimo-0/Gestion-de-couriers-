<?php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourrierArriveController;
use App\Http\Controllers\CourrierDepartController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RapportController;



Route::middleware('guest')->group(function () {
    Route::get('/login',            [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',           [AuthController::class, 'login']);
    Route::get('/register',         [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',        [AuthController::class, 'register']);
    Route::get('/forgot-password',  [AuthController::class, 'showForgotPassword'])->name('forgot.password');
    Route::post('/forgot-password', [AuthController::class, 'sendResetCode']);
    Route::get('/reset-password',   [AuthController::class, 'showResetPassword'])->name('reset.password');
    Route::post('/reset-password',  [AuthController::class, 'resetPassword']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('courriers/arrive', [CourrierArriveController::class, 'index'])->name('arrive.index');
    Route::get('courriers/arrive/create', [CourrierArriveController::class, 'create'])->name('arrive.create');
    Route::post('courriers/arrive', [CourrierArriveController::class, 'store'])->name('arrive.store');

    Route::get('courriers/depart', [CourrierDepartController::class, 'index'])->name('depart.index');
    Route::get('courriers/depart/create', [CourrierDepartController::class, 'create'])->name('depart.create');
    Route::post('courriers/depart', [CourrierDepartController::class, 'store'])->name('depart.store');

    Route::get('courriers/arrive/{arrive}', [CourrierArriveController::class, 'show'])->name('arrive.show');
    Route::get('courriers/arrive/{arrive}/edit', [CourrierArriveController::class, 'edit'])->name('arrive.edit');
    Route::put('courriers/arrive/{arrive}', [CourrierArriveController::class, 'update'])->name('arrive.update');
    Route::delete('courriers/arrive/{arrive}', [CourrierArriveController::class, 'destroy'])->name('arrive.destroy');

    Route::get('courriers/depart/{depart}', [CourrierDepartController::class, 'show'])->name('depart.show');
    Route::get('courriers/depart/{depart}/edit', [CourrierDepartController::class, 'edit'])->name('depart.edit');
    Route::put('courriers/depart/{depart}', [CourrierDepartController::class, 'update'])->name('depart.update');
    Route::delete('courriers/depart/{depart}', [CourrierDepartController::class, 'destroy'])->name('depart.destroy');

    Route::middleware('role:directeur')->group(function () {
        Route::get('/utilisateurs', [UserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
        Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    });
});