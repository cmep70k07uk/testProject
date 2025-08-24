<?php

use App\Http\Controllers\LeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LeadController::class, 'showForm'])->name('lead.form');

Route::post('/submit-lead', [LeadController::class, 'registration'])->name('lead.submit');

Route::get('/leads', [LeadController::class, 'showLeads'])->name('lead.list');

Route::get('/leads/filter', [LeadController::class, 'filterLeads'])->name('lead.filter');


