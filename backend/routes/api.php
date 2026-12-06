
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\ReviewerController;
use App\Http\Controllers\Api\AssignmentController;

Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/reviewers', [ReviewerController::class, 'index']);

Route::get('/assignments', [AssignmentController::class, 'index']);
Route::post('/assign', [AssignmentController::class, 'store']);
