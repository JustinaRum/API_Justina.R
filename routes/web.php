<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\LangController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CarImageController;

Auth::routes();

Route::group(['middleware' => ['auth']], function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
        ->name('home');

    Route::get('/changeLanguage/{lang}', [LangController::class, 'changeLanguage'])
        ->name('lang.changeLanguage');

    Route::get('/', [LecturerController::class, 'index'])
        ->name('lecturer.index');

    Route::get('/orderBy/{field}/{order}', [LecturerController::class, 'orderBy'])
        ->name('lecturer.orderBy');

    Route::post('/filterBy', [LecturerController::class, 'filterBy'])
        ->name('lecturer.filterBy');

    Route::resource('subjects', SubjectController::class)
        ->only(['index']);

    Route::resource('cars', CarController::class);

    Route::delete(
        '/car-images/{carImage}',
        [CarImageController::class, 'destroy']
    )->name('car-images.destroy');

    Route::group(['middleware' => [\App\Http\Middleware\Testas::class]], function () {

        Route::resource('subjects', SubjectController::class)
            ->except(['index']);

        Route::get('/lecturer/create', [LecturerController::class, 'create'])
            ->name('lecturer.create');

        Route::post('/lecturer', [LecturerController::class, 'store'])
            ->name('lecturer.store');

        Route::get('/lecturer/{lecturer}', [LecturerController::class, 'edit'])
            ->name('lecturer.edit');

        Route::put('/lecturer/{lecturer}', [LecturerController::class, 'update'])
            ->name('lecturer.update');

        Route::get('/lecturer/{lecturer}/destroy', [LecturerController::class, 'destroy'])
            ->name('lecturer.destroy');

        Route::get('/lecturer/{lecturer}/deletePhoto', [LecturerController::class, 'deletePhoto'])
            ->name('lecturer.deletePhoto');
    });
});
