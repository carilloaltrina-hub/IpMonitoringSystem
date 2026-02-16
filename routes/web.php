<?php

use App\Http\Controllers\ApplicationController;
use Illuminate\Support\Facades\Route;

// Home page - redirects to dashboard
Route::get('/', function () {
    return redirect()->route('dashboard');
})->name('home');

// Dashboard page
Route::get('/dashboard', function () {
    $applications = \App\Models\Application::with(['classifications', 'inventors'])
        ->orderBy('created_at', 'desc')
        ->take(5)
        ->get();
    
    return view('dashboard', compact('applications'));
})->name('dashboard');

// Application routes
Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/applications/new', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/applications', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
Route::get('/applications/{id}/edit', [ApplicationController::class, 'edit'])->name('applications.edit');
Route::put('/applications/{id}', [ApplicationController::class, 'update'])->name('applications.update');
Route::delete('/applications/{id}', [ApplicationController::class, 'destroy'])->name('applications.destroy');