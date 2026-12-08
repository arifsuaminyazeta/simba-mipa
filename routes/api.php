<?php

use App\Http\Controllers\Api\ScholarshipApiController;
use Illuminate\Support\Facades\Route;

Route::get('/scholarships', [ScholarshipApiController::class, 'scholarships']);
Route::get('/awardees/statistics', [ScholarshipApiController::class, 'awardeeStatistics']);