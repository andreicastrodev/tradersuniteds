<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\CircleApiController;

use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    // Route::get('register', [RegisteredUserController::class, 'create'])
    //             ->name('register');

    Route::get('register', [CircleApiController::class, 'request_invitation'])
        ->name('register');

    Route::post('/api/verify-email', [RegisteredUserController::class, 'verifyUser']);

    Route::post('/api/user-save-email', [RegisteredUserController::class, 'saveEmail'])->name('save.email');

    Route::get('/api/user-save-email', function () {
        return redirect('/');
    });
    
    Route::post('/api/register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
                ->name('login');

    // Route::get('/login', function () {
    //     return redirect('https://communitrade.tradersunited.org/sign_in');
    // });

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
                ->name('password.request');

    // Route::get('/forgot-password', function () {
    //     return redirect('https://communitrade.tradersunited.org/users/password/new');
    // });


    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
                ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
                ->name('password.reset');       

    Route::post('reset-password', [NewPasswordController::class, 'store'])
                ->name('password.update');

    // Route::get('request_invitation', [CircleApiController::class, 'request_invitation'])
    //     ->name('request_invitation');

    Route::post('send_circle_invitation', [CircleApiController::class, 'send_invitation'])
        ->name('send_circle_invitation');
    Route::get('/send_circle_invitation', function () {
        return redirect('/');
    });

});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', [EmailVerificationPromptController::class, '__invoke'])
                ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', [VerifyEmailController::class, '__invoke'])
                ->middleware(['signed', 'throttle:6,1'])
                ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
                ->middleware('throttle:6,1')
                ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
                ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
                ->name('logout');
    // Define the logout route
    Route::get('/user/logout', [AuthenticatedSessionController::class, 'destroy']);
});
