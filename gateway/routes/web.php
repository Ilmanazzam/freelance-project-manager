<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(EnsureAuthenticated::class)->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('clients', ClientController::class)->except(['show']);
    Route::resource('projects', ProjectController::class);

    Route::post('/projects/{project}/milestones', [MilestoneController::class, 'store'])->name('projects.milestones.store');
    Route::get('/projects/{project}/milestones/{milestone}/edit', [MilestoneController::class, 'edit'])->name('projects.milestones.edit');
    Route::put('/projects/{project}/milestones/{milestone}', [MilestoneController::class, 'update'])->name('projects.milestones.update');
    Route::delete('/projects/{project}/milestones/{milestone}', [MilestoneController::class, 'destroy'])->name('projects.milestones.destroy');

    Route::post('/projects/{project}/invoices', [InvoiceController::class, 'store'])->name('projects.invoices.store');
    Route::get('/projects/{project}/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('projects.invoices.edit');
    Route::put('/projects/{project}/invoices/{invoice}', [InvoiceController::class, 'update'])->name('projects.invoices.update');
    Route::delete('/projects/{project}/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('projects.invoices.destroy');
});
