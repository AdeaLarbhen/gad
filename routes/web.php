<?php

use App\Http\Controllers\ApplicationFormController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EgovController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GeneralIntakeFormController;
use App\Http\Controllers\ImportExportController;
use App\Http\Controllers\IndigencyScorecardController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScholarshipApplicationController;
use App\Http\Controllers\ScholarshipIndigencyController;
use App\Http\Controllers\PwdCashGiftController;
use App\Http\Controllers\ResidentController;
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

Route::middleware(['auth', 'active'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('permission:dashboard,view')
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | CLIENTS MODULE
    |--------------------------------------------------------------------------
    */
    Route::resource('clients', ClientController::class)
        ->middlewareFor(['index', 'show'], 'permission:clients,view')
        ->middlewareFor(['create', 'store'], 'permission:clients,create')
        ->middlewareFor(['edit', 'update'], 'permission:clients,edit')
        ->middlewareFor('destroy', 'permission:clients,delete');

    Route::prefix('residents')->name('residents.')->group(function () {
        Route::get('/', [ResidentController::class, 'index'])->middleware('permission:residents,view')->name('index');
        Route::get('/search', [ResidentController::class, 'search'])->name('search');
        Route::post('/import', [ResidentController::class, 'import'])->middleware('permission:residents,create')->name('import');
        Route::get('/export', [ResidentController::class, 'export'])->middleware('permission:residents,export')->name('export');
        Route::get('/{resident}', [ResidentController::class, 'show'])->middleware('permission:residents,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | FORMS MODULE (UPLOADABLE PRINTABLE FORMS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('forms')->name('forms.')->group(function () {
        Route::get('/', [FormController::class, 'index'])->middleware('permission:forms,view')->name('index');
        Route::post('/', [FormController::class, 'store'])->middleware('permission:forms,create')->name('store');
        Route::get('/{uploadedForm}/view', [FormController::class, 'viewForm'])->middleware('permission:forms,view')->name('view');
        Route::get('/{uploadedForm}/download', [FormController::class, 'download'])->middleware('permission:forms,export')->name('download');
        Route::delete('/{uploadedForm}', [FormController::class, 'destroy'])->middleware('permission:forms,delete')->name('destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | APPLICATION FORMS MODULE (MSWD CORE SYSTEM)
    |--------------------------------------------------------------------------
    | Dynamic MSWD Application Forms Viewer
    */
    Route::prefix('applications')->name('applications.')->group(function () {

        Route::get('/{form}', [ApplicationFormController::class, 'show'])
            ->middleware('permission:clients,view')
            ->name('show');

    });

    /*
    |--------------------------------------------------------------------------
    | GENERAL INTAKE FORM MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('general-intake')->name('general-intake.')->group(function () {
        Route::get('/', [GeneralIntakeFormController::class, 'index'])->middleware('permission:general-intake,view')->name('index');
        Route::get('/create', [GeneralIntakeFormController::class, 'create'])->middleware('permission:general-intake,create')->name('create');
        Route::post('/', [GeneralIntakeFormController::class, 'store'])->middleware('permission:general-intake,create')->name('store');
        Route::get('/{generalIntakeForm}/edit', [GeneralIntakeFormController::class, 'edit'])->middleware('permission:general-intake,edit')->name('edit');
        Route::put('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'update'])->middleware('permission:general-intake,edit')->name('update');
        Route::delete('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'destroy'])->middleware('permission:general-intake,delete')->name('destroy');
        Route::get('/{generalIntakeForm}', [GeneralIntakeFormController::class, 'show'])->middleware('permission:general-intake,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | INDIGENCY SCORECARD MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('indigency-scorecard')->name('indigency-scorecard.')->group(function () {
        Route::get('/', [IndigencyScorecardController::class, 'index'])->middleware('permission:indigency-scorecard,view')->name('index');
        Route::get('/create', [IndigencyScorecardController::class, 'create'])->middleware('permission:indigency-scorecard,create')->name('create');
        Route::post('/', [IndigencyScorecardController::class, 'store'])->middleware('permission:indigency-scorecard,create')->name('store');
        Route::get('/{indigencyScorecard}/edit', [IndigencyScorecardController::class, 'edit'])->middleware('permission:indigency-scorecard,edit')->name('edit');
        Route::put('/{indigencyScorecard}', [IndigencyScorecardController::class, 'update'])->middleware('permission:indigency-scorecard,edit')->name('update');
        Route::delete('/{indigencyScorecard}', [IndigencyScorecardController::class, 'destroy'])->middleware('permission:indigency-scorecard,delete')->name('destroy');
        Route::get('/{indigencyScorecard}', [IndigencyScorecardController::class, 'show'])->middleware('permission:indigency-scorecard,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | SCHOLARSHIP APPLICATION MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('scholarship-application')->name('scholarship-application.')->group(function () {
        Route::get('/', [ScholarshipApplicationController::class, 'index'])->middleware('permission:scholarship-application,view')->name('index');
        Route::get('/create', [ScholarshipApplicationController::class, 'create'])->middleware('permission:scholarship-application,create')->name('create');
        Route::post('/', [ScholarshipApplicationController::class, 'store'])->middleware('permission:scholarship-application,create')->name('store');
        Route::get('/{scholarshipApplication}/edit', [ScholarshipApplicationController::class, 'edit'])->middleware('permission:scholarship-application,edit')->name('edit');
        Route::put('/{scholarshipApplication}', [ScholarshipApplicationController::class, 'update'])->middleware('permission:scholarship-application,edit')->name('update');
        Route::delete('/{scholarshipApplication}', [ScholarshipApplicationController::class, 'destroy'])->middleware('permission:scholarship-application,delete')->name('destroy');
        Route::get('/{scholarshipApplication}', [ScholarshipApplicationController::class, 'show'])->middleware('permission:scholarship-application,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | SCHOLARSHIP INDIGENCY MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('scholarship-indigency')->name('scholarship-indigency.')->group(function () {
        Route::get('/', [ScholarshipIndigencyController::class, 'index'])->middleware('permission:scholarship-indigency,view')->name('index');
        Route::get('/create', [ScholarshipIndigencyController::class, 'create'])->middleware('permission:scholarship-indigency,create')->name('create');
        Route::post('/', [ScholarshipIndigencyController::class, 'store'])->middleware('permission:scholarship-indigency,create')->name('store');
        Route::get('/{scholarshipIndigency}/edit', [ScholarshipIndigencyController::class, 'edit'])->middleware('permission:scholarship-indigency,edit')->name('edit');
        Route::put('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'update'])->middleware('permission:scholarship-indigency,edit')->name('update');
        Route::delete('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'destroy'])->middleware('permission:scholarship-indigency,delete')->name('destroy');
        Route::get('/{scholarshipIndigency}', [ScholarshipIndigencyController::class, 'show'])->middleware('permission:scholarship-indigency,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | PWD CASH GIFT MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('pwd-cash-gift')->name('pwd-cash-gift.')->group(function () {
        Route::get('/', [PwdCashGiftController::class, 'index'])->middleware('permission:pwd-cash-gift,view')->name('index');
        Route::get('/create', [PwdCashGiftController::class, 'create'])->middleware('permission:pwd-cash-gift,create')->name('create');
        Route::post('/', [PwdCashGiftController::class, 'store'])->middleware('permission:pwd-cash-gift,create')->name('store');
        Route::get('/{pwdCashGift}/edit', [PwdCashGiftController::class, 'edit'])->middleware('permission:pwd-cash-gift,edit')->name('edit');
        Route::put('/{pwdCashGift}', [PwdCashGiftController::class, 'update'])->middleware('permission:pwd-cash-gift,edit')->name('update');
        Route::delete('/{pwdCashGift}', [PwdCashGiftController::class, 'destroy'])->middleware('permission:pwd-cash-gift,delete')->name('destroy');
        Route::get('/{pwdCashGift}', [PwdCashGiftController::class, 'show'])->middleware('permission:pwd-cash-gift,view')->name('show');
    });

    /*
    |--------------------------------------------------------------------------
    | APPOINTMENTS MODULE
    |--------------------------------------------------------------------------
    */
    Route::resource('appointments', AppointmentController::class)
        ->only(['index', 'store', 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | LEAVE MANAGEMENT MODULE
    |--------------------------------------------------------------------------
    */
    Route::prefix('leave-requests')->name('leave-requests.')->group(function () {
        Route::get('/', [LeaveRequestController::class, 'index'])->middleware('permission:leave-requests,view')->name('index');
        Route::get('/create', [LeaveRequestController::class, 'create'])->middleware('permission:leave-requests,create')->name('create');
        Route::post('/', [LeaveRequestController::class, 'store'])->middleware('permission:leave-requests,create')->name('store');
        Route::patch('/{leaveRequest}/approve', [LeaveRequestController::class, 'approve'])->middleware('permission:leave-requests,approve')->name('approve');
        Route::patch('/{leaveRequest}/disapprove', [LeaveRequestController::class, 'disapprove'])->middleware('permission:leave-requests,approve')->name('disapprove');
        Route::patch('/balances/{user}', [LeaveRequestController::class, 'updateBalance'])->middleware('permission:leave-requests,edit')->name('balances.update');
    });

    Route::prefix('approvals')->name('approvals.')->middleware('permission:approvals,view')->group(function () {
        Route::get('/pending', [ApprovalController::class, 'pending'])->name('pending');
        Route::get('/approved', [ApprovalController::class, 'approved'])->name('approved');
        Route::get('/disapproved', [ApprovalController::class, 'disapproved'])->name('disapproved');
        Route::patch('/{type}/{id}/approve', [ApprovalController::class, 'approve'])->middleware('permission:approvals,approve')->name('approve');
        Route::patch('/{type}/{id}/disapprove', [ApprovalController::class, 'disapprove'])->middleware('permission:approvals,approve')->name('disapprove');
        Route::patch('/{type}/{id}/return', [ApprovalController::class, 'returnForRevision'])->middleware('permission:approvals,approve')->name('return');
    });

    /*
    |--------------------------------------------------------------------------
    | eGOV QR SYSTEM
    |--------------------------------------------------------------------------
    */
    Route::get('/egov/client/{uuid}', [EgovController::class, 'show'])
        ->name('egov.client');

    Route::get('/egov/general-intake/{uuid}', [EgovController::class, 'generalIntake'])
        ->name('egov.general-intake');

    Route::middleware('administrator')->group(function () {

        /*
        |--------------------------------------------------------------------------
        | IMPORT / EXPORT MODULE
        |--------------------------------------------------------------------------
        */
        Route::prefix('import-export')->name('import-export.')->group(function () {

            Route::get('/', [ImportExportController::class, 'index'])->middleware('permission:import-export,view')
                ->name('index');

            Route::post('/import', [ImportExportController::class, 'import'])->middleware('permission:import-export,create')
                ->name('import');

            Route::get('/export/{type}', [ImportExportController::class, 'export'])->middleware('permission:import-export,export')
                ->name('export');
        });

        /*
        |--------------------------------------------------------------------------
        | USER MANAGEMENT
        |--------------------------------------------------------------------------
        */
        Route::resource('users', UserController::class)->except(['show'])
            ->middlewareFor('index', 'permission:users,view')
            ->middlewareFor(['create', 'store'], 'permission:users,create')
            ->middlewareFor(['edit', 'update'], 'permission:users,edit')
            ->middlewareFor('destroy', 'permission:users,delete');

        Route::patch('/users/{user}/toggle', [UserController::class, 'toggle'])
            ->middleware('permission:users,edit')
            ->name('users.toggle');

        /*
        |--------------------------------------------------------------------------
        | SETTINGS
        |--------------------------------------------------------------------------
        */
        Route::view('/settings', 'settings.index')
            ->middleware('permission:settings,view')
            ->name('settings.index');

        Route::view('/activity', 'activity.index')
            ->middleware('permission:activity,view')
            ->name('activity.index');

    });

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
