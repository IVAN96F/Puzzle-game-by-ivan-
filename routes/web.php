<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\GameController;

Route::get('/', [GameController::class, 'index']);
Route::post('/api/score', [GameController::class, 'saveScore']);
Route::get('/api/leaderboard/{level}', [GameController::class, 'getLeaderboard']);
Route::get('/api/images', [GameController::class, 'getImages']);
Route::get('/api/profile/{user}', [GameController::class, 'getProfile']);
Route::post('/api/progress', [GameController::class, 'updateProgress']);

// Admin Routes
Route::get('/admin', [GameController::class, 'admin']);
Route::post('/admin/upload', [GameController::class, 'uploadImage']);
Route::get('/admin/delete-image', [GameController::class, 'deleteImage']);
Route::get('/admin/delete-user/{name}', [GameController::class, 'deleteUser']);

