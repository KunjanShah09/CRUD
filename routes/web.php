<?php
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\StudentFullController;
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

Route::get('/',[StudentFullController::class,'index'])->name('index');
Route::resource('students', StudentController::class);
Route::resource('students_full', StudentFullController::class);


Route::post('/students_full/upload-csv', [StudentFullController::class, 'upload'])
    ->name('students_full.uploadCsv');


Route::get('/notifications/fetch', [NotificationController::class, 'fetchNotifications']);

