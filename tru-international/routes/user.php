<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\FileUploadController;
use App\Http\Controllers\EducationLessonController;

Route::middleware('auth')->group(function () {
    // Route::get('/get_user_info', [UserController::class, 'getUserInfo'])->name('user_info');
    // Route::get('/user_circle_registration', [UserController::class, 'CircleApi'])->name('user_circle');
    Route::post('/user_information_update', [UserController::class, 'Update_user_info'])->name('user_information');
    Route::post('/user_profile_img_update', [UserController::class, 'Update_user_profile_img'])->name('user_profile_img');
    Route::post('/update_user_password', [UserController::class, 'Update_user_password'])->name('user_password');
});
// Route::get('/get_user_info_public', [UserController::class, 'getUserInfo_public'])->name('user_info_public');
Route::post('/user_short_information_update', [UserController::class, 'UserShortProfileUpdate']);
Route::post('/user_short_information_update_skip', [UserController::class, 'UserShortProfileUpdate_skip']);
Route::post('/user_survey/{ActiveID}', [UserController::class, 'UserSurvey']);
Route::post('/upload', [FileUploadController::class, 'upload'])->name('file.upload');