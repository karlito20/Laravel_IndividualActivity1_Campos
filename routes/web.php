<?php

use App\Http\Controllers\CandidateController;
use Illuminate\Support\Facades\Route;



Route::get('/', [CandidateController::class, 'index']);
Route::post('/add', [CandidateController::class, 'add']);
Route::get('/edit/{id}', [CandidateController::class, 'edit']);
Route::post('/update/{id}', [CandidateController::class, 'update']);
Route::get('/delete/{id}', [CandidateController::class, 'delete']);