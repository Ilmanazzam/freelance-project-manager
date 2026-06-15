<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MilestoneController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\VerifyJwtToken;
use Illuminate\Support\Facades\Route;

Route::middleware(VerifyJwtToken::class)->group(function () {
    Route::apiResource('clients', ClientController::class);

    Route::apiResource('projects', ProjectController::class);

    Route::apiResource('projects.milestones', MilestoneController::class)->except(['show']);

    Route::apiResource('projects.invoices', InvoiceController::class)->except(['show']);
});
