<?php

use App\Http\Controllers\ApplicationFormController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EgovController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GeneralIntakeFormController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarshipIndigencyController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});

require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | CLIENTS MODULE
    |--------------------------------------------------------------------------
    */
    Route::resource('clients', ClientController::class);

    /*
    |--------------------------------------------------------------------------
    | FORMS MODULE (UPLOADABLE PRINTABLE FORMS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('forms')->name('forms.')->group(function () {
        Route::get('/', [FormController::class, 'index'])->name('index');
        Route::post('/', [FormController::class, 'store'])->name('store');
        Route::get('/{uploadedForm}/view', [FormController::class, 'viewForm'])->name('view');
        Route::get('/{uploadedForm}/download', [FormController::class, 'download'])->name('download');
        Route::delete('/{uploadedForm}', [FormController::class, 'destroy'])->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | APPLICATION FORMS MODULE (MSWD CORE SYSTEM)
    |--------------------------------------------------------------------------
    | Dynamic MSWD Application Forms Viewer
    */
    Route::prefix('applications')->name('applications.')->group(function () {

        Route::get('/{form}', [ApplicationFormController::class, 'show'])
            ->name('show');

    });

    /*
    |--------------------------------------------------------------------------
    | SCHOLARSHIP INDIGENCY MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('scholarship-indigency')->name('scholarship-indigency.')->group(function () {
        Route::get('/', [ScholarshipIndigencyController::class, 'index'])->name('index');
        Route::get('/create', [ScholarshipIndigencyController::class, 'create'])->name('create');
        Route::post('/', [ScholarshipIndigencyController::class, 'store'])->name('store');
        Route::get('/{scholarshipIndigency}/edit', [ScholarshipIndigencyController::class, 'edit'])->name('edit');
        Route::put('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'update'])->name('update');
        Route::delete('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'destroy'])->name('destroy');
        Route::get('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'show'])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | GENERAL INTAKE FORM MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('general-intake')->name('general-intake.')->group(function () {
        Route::get('/', [GeneralIntakeFormController::class, 'index'])->name('index');
        Route::get('/create', [GeneralIntakeFormController::class, 'create'])->name('create');
        Route::post('/', [GeneralIntakeFormController::class, 'store'])->name('store');
        Route::get('/{generalIntakeForm}/edit', [GeneralIntakeFormController::class, 'edit'])->name('edit');
        Route::put('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'update'])->name('update');
        Route::delete('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'destroy'])->name('destroy');
        Route::get('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'show'])->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS MODULE
    |--------------------------------------------------------------------------
    */
    Route::resource('appointments', AppointmentController::class);

    /*
    |--------------------------------------------------------------------------
    | eGOV QR SYSTEM
    |--------------------------------------------------------------------------
    */
    Route::get('/egov/client/{uuid}', [EgovController::class, 'show'])
        ->name('egov.client');

    Route::get('/egov/general-intake/{uuid}', [EgovController::class, 'generalIntake'])
        ->name('egov.general-intake');

    /*
    |--------------------------------------------------------------------------
    | IMPORT / EXPORT MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('import-export')->name('import-export.')->group(function () {

        Route::get('/', [ImportExportController::class, 'index'])
            ->name('index');

        Route::post('/import', [ImportExportController::class, 'import'])
            ->name('import');

        Route::get('/export/{type}', [ImportExportController::class, 'export'])
            ->name('export');
    });

    /*
    |--------------------------------------------------------------------------
    | USER MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::resource('users', UserController::class);

    Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])
        ->name('users.toggle');

    /*
    |--------------------------------------------------------------------------
    | SETTINGS
    |--------------------------------------------------------------------------
    */
    Route::view('/settings', 'settings.index')
        ->name('settings.index');

    Route::view('/activity', 'activity.index')
        ->name('activity.index');

    /*
    |--------------------------------------------------------------------------
    | PROFILE MANAGEMENT
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')->name('profile.')->group(function () {

        Route::get('/', [ProfileController::class, 'edit'])
            ->name('edit');

        Route::patch('/', [ProfileController::class, 'update'])
            ->name('update');

        Route::delete('/', [ProfileController::class, 'destroy'])
            ->name('destroy');
    });

});
