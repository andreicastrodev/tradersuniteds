<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EducationLessonController;

Route::middleware('auth')->group(function () {
    Route::post('/lesson/complete', [EducationLessonController::class, 'completeLesson'])->name('lesson.complete');
});


