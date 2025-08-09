<?php
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group(['middleware' => ['check.api.key']], function () {
    Route::prefix('v1/public')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::post('/login', [\App\Http\Controllers\Authentication\AuthController::class, 'onLogin']);
        });
    });
});

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::prefix('v1')->group(function () {
        Route::prefix('auth')->group(function () {
            Route::delete('/logout', [\App\Http\Controllers\Authentication\AuthController::class, 'onLogout']);
        });
    });
});

Route::group(['middleware' => ['auth:sanctum', 'check.role.permission']], function () {
    Route::prefix('v1')->group(function () {
        Route::prefix('user/personal-information')->group(function () {
            Route::post('/create', [\App\Http\Controllers\User\PersonalInformationController::class, 'onCreate'])->name('M-USR-PER.create');
            Route::post('/update/{id}', [\App\Http\Controllers\User\PersonalInformationController::class, 'onUpdate'])->name('M-USR-PER.update');
            Route::delete('/delete/{id}', [\App\Http\Controllers\User\PersonalInformationController::class, 'onDelete'])->name('M-USR-PER.delete');
            Route::get('/get/{id}', [\App\Http\Controllers\User\PersonalInformationController::class, 'onGet'])->name('M-USR-PER.get');
            Route::get('/current/get/{status?}', [\App\Http\Controllers\User\PersonalInformationController::class, 'onGetCurrent'])->name('M-USR-PER.get-current');
        });

        Route::prefix('user/contact-information')->group(function () {
            Route::post('/create', [\App\Http\Controllers\User\ContactInformationController::class, 'onCreate'])->name('M-USR-CON.create');
            Route::post('/update/{id}', [\App\Http\Controllers\User\ContactInformationController::class, 'onUpdate'])->name('M-USR-CON.update');
            Route::delete('/delete/{id}', [\App\Http\Controllers\User\ContactInformationController::class, 'onDelete'])->name('M-USR-CON.delete');
            Route::get('/get/{id}', [\App\Http\Controllers\User\ContactInformationController::class, 'onGet'])->name('M-USR-CON.get');
            Route::get('/current/get/{status?}', [\App\Http\Controllers\User\ContactInformationController::class, 'onGetCurrent'])->name('M-USR-CON.get-current');
        });

        Route::prefix('user/enroll-assign')->group(function () {
            Route::post('/create', [\App\Http\Controllers\User\EnrollAssignController::class, 'onCreate'])->name('M-ENR-USR.create');
            Route::post('/update/{id}', [\App\Http\Controllers\User\EnrollAssignController::class, 'onUpdate'])->name('M-ENR-USR.update');
            Route::delete('/delete/{id}', [\App\Http\Controllers\User\EnrollAssignController::class, 'onDelete'])->name('M-ENR-USR.delete');
        });
    });
});
