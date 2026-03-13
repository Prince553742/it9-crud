<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssignmentController;
use resources\views\welcome;

Route::get('/', [AssignmentController::class, 'index']);
Route::post('/assignment', [AssignmentController::class, 'store']);
Route::get('/assignment/create', [AssignmentController::class, 'create']);

Route::get('/assignment/{id}/edit', [AssignmentController::class, 'edit']);
Route::put('/assignment/{id}', [AssignmentController::class, 'update']);
Route::delete('/assignment/{id}', [AssignmentController::class, 'destroy']);