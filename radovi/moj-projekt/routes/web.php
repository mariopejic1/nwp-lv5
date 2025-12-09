<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users');
    Route::post('/admin/users/{user}/role', [UserController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/available', [TaskController::class, 'available'])->name('tasks.available');
    Route::post('/tasks/{task}/apply', [TaskController::class, 'apply'])->name('tasks.apply');
    Route::get('/tasks/{task}/applicants', [TaskController::class, 'applicants'])->name('tasks.applicants');
    Route::post('/tasks/{task}/accept/{student}', [TaskController::class, 'accept'])->name('tasks.accept');
    Route::get('/tasks/applicants', [TaskController::class, 'applicantsList'])->name('tasks.applicantsList');
});

Route::get('lang/{locale}', function ($locale) {
    if (in_array($locale, ['en','hr'])) {
        session(['locale' => $locale]); 
    }
    return redirect()->back(); 
})->name('lang.switch');



require __DIR__.'/auth.php';
