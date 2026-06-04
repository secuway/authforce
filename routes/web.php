<?php

use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EndpointsController;
use App\Http\Controllers\FileSenderController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GravityZoneController;
use App\Http\Controllers\PrinterBrandController;
use App\Http\Controllers\PrinterServiceController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\UsageController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PrinterController;
use App\Http\Controllers\PasswordSetController;
use App\Http\Controllers\ComplexityController;
use App\Http\Controllers\NotificationsController;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

Route::get('/' , [FileSenderController::class, 'app'])->name('file-sender.app');

Route::get('/login', function () {
    return Redirect::to('app/login');
})->name('login.redirect');

Route::group(['prefix' => 'auth'], function () {
    Route::get('/redirect', [AuthController::class, 'redirect'])->name('auth.redirect');
    Route::get('/callback', [AuthController::class, 'callback'])->name('auth.callback');
});

Route::group(['prefix' => 'formulieren'], function () {
    Route::get('/', [FormController::class, 'invoke'])->name('forms.invoke');
    Route::get('/{company}/{form?}', [FormController::class, 'index'])->name('forms.index');
});

Route::group(['prefix' => 'app'], function () {

    Route::get('/', [AuthController::class, 'index'])->name('login');
    Route::get('/login', [AuthController::class, 'index'])->name('login');

    Route::group(['prefix' => 'auth'], function () {
        Route::post('/legacy-login', [AuthController::class, 'login'])->name('auth.login');
        Route::get('/redirect', [AuthController::class, 'redirect'])->name('auth.redirect');
        Route::get('/callback', [AuthController::class, 'callback'])->name('auth.callback');
        Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth'])->name('dashboard');
    Route::get('/passwords/{zipCode}/{houseNumber}/{addition?}/{set?}', [DashboardController::class, 'passwords'])->middleware(['auth'])->name('passwords');

    Route::group(['prefix' => 'file-sender', 'middleware' => 'auth'], function () {
        Route::get('/', [FileSenderController::class, 'index'])->name('file-sender');
        Route::get('/create', [FileSenderController::class, 'create'])->name('file-sender.create');
        Route::get('/{file}', [FileSenderController::class, 'show'])->name('file-sender.show');

        Route::delete('/{file}', [FileSenderController::class, 'destroy'])->name('file-sender.destroy');
        Route::post('/', [FileSenderController::class, 'store'])->name('file-sender.store');
    });

    Route::group(['prefix' => 'print-service', 'middleware' => 'auth'], function () {
        Route::get('/', [PrinterServiceController::class, 'index'])->name('print-service');
        Route::get('/create', [PrinterServiceController::class, 'create'])->name('print-service.create');
        Route::get('/{service}', [PrinterServiceController::class, 'show'])->name('print-service.show');

        Route::delete('/{service}', [PrinterServiceController::class, 'destroy'])->name('print-service.destroy');
        Route::post('/', [PrinterServiceController::class, 'store'])->name('print-service.store');
        Route::post('/{service}', [PrinterServiceController::class, 'update'])->name('print-service.update');
    });

    Route::group(['prefix' => 'usage', 'middleware' => 'auth'], function () {
       Route::get('/', [UsageController::class, 'index'])->name('usage');
       Route::get('/refresh', [UsageController::class, 'refresh'])->name('usage.refresh');
    });

    Route::group(['prefix' => 'notifications', 'middleware' => 'auth'], function () {
       Route::get('/', [NotificationsController::class, 'index'])->name('notifications');
       Route::get('/{notification}', [NotificationsController::class, 'show'])->name('notifications.show');
    });

    Route::group(['prefix' => 'endpoints', 'middleware' => 'auth'], function () {
        Route::get('/', [EndpointsController::class, 'index'])->name('endpoints');
    });

    Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
        // Users routes
        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::get('/users/{user}', [UserController::class, 'show'])->name('admin.users.show');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::post('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

        // Password sets routes
        Route::get('/password-sets', [PasswordSetController::class, 'index'])->name('admin.password-sets');
        Route::get('/password-sets/create', [PasswordSetController::class, 'create'])->name('admin.password-sets.create');
        Route::get('/password-sets/{set}', [PasswordSetController::class, 'show'])->name('admin.password-sets.show');

        Route::delete('/password-sets/{set}', [PasswordSetController::class, 'destroy'])->name('admin.password-sets.destroy');
        Route::post('/password-sets', [PasswordSetController::class, 'store'])->name('admin.password-sets.store');
        Route::post('/password-sets/{set}', [PasswordSetController::class, 'update'])->name('admin.password-sets.update');

        // Complexity routes
        Route::get('/complexity', [ComplexityController::class, 'index'])->name('admin.complexity');
        Route::get('/complexity/create', [ComplexityController::class, 'create'])->name('admin.complexity.create');
        Route::get('/complexity/{complexity}', [ComplexityController::class, 'show'])->name('admin.complexity.show');

        Route::delete('/complexity/{complexity}', [ComplexityController::class, 'destroy'])->name('admin.complexity.destroy');
        Route::post('/complexity', [ComplexityController::class, 'store'])->name('admin.complexity.store');
        Route::post('/complexity/{complexity}', [ComplexityController::class, 'update'])->name('admin.complexity.update');

        Route::get('/printers', [PrinterController::class, 'index'])->name('admin.printers');
        Route::get('/printers/create', [PrinterController::class, 'create'])->name('admin.printers.create');
        Route::get('/printers/{printer}', [PrinterController::class, 'show'])->name('admin.printers.show');

        Route::delete('/printers/brands/{brand}', [PrinterBrandController::class, 'destroy'])->name('admin.printers.brands.destroy');
        Route::post('/printers/brands/create', [PrinterBrandController::class, 'store'])->name('admin.printers.brands.store');
        Route::post('/printers/brands/{brand}', [PrinterBrandController::class, 'update'])->name('admin.printers.brands.update');

        Route::get('/bitdefender/register', [GravityZoneController::class, 'register'])->name('admin.bitdefender.register');
        Route::get('/bitdefender', [GravityZoneController::class, 'index'])->name('admin.bitdefender');
        Route::post('/bitdefender/update', [GravityZoneController::class, 'update'])->name('admin.bitdefender.update');

        Route::get('/companies', [CompanyController::class, 'index'])->name('admin.companies');
        Route::get('/companies/create', [CompanyController::class, 'create'])->name('admin.companies.create');
        Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('admin.companies.show');

        Route::delete('/companies/{company}', [CompanyController::class, 'destroy'])->name('admin.companies.destroy');
        Route::post('/companies/create', [CompanyController::class, 'store'])->name('admin.companies.store');
        Route::post('/companies/{company}', [CompanyController::class, 'update'])->name('admin.companies.update');

        Route::group(['prefix' => 'subscriptions'], function () {
            Route::post('/{company}', [SubscriptionController::class, 'store'])->name('admin.subscriptions.store');
            Route::delete('/{company}', [SubscriptionController::class, 'destroy'])->name('admin.subscriptions.destroy');
            Route::post('/stop/{company}', [SubscriptionController::class, 'stop'])->name('admin.subscriptions.stop');
        });

        Route::group(['prefix' => 'settings'], function () {
            Route::get('/common', [SettingsController::class, 'index'])->name('admin.settings.common');
            Route::post('/common', [SettingsController::class, 'update'])->name('admin.settings.common.update');

            Route::get('/subscriptions', [SettingsController::class, 'subscriptions'])->name('admin.settings.subscriptions');
            Route::post('/subscriptions', [SettingsController::class, 'updateSubscriptions'])->name('admin.settings.subscriptions.update');
        });

        //    Route::get('/printers/{printer}', [PrinterController::class, 'show'])->name('admin.printers.show');
        //
        //    Route::delete('/printers/{printer}', [PrinterController::class, 'destroy'])->name('admin.printers.destroy');
        //    Route::post('/printers', [PrinterController::class, 'store'])->name('admin.printers.store');
        //    Route::post('/printers/{printer}', [PrinterController::class, 'update'])->name('admin.printers.update');

    });

});
