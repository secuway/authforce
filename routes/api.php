<?php

use App\Http\Controllers\EndpointsController;
use App\Http\Controllers\FileSenderController;
use App\Http\Controllers\UsageController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\GravityZoneController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GenerateController;
use App\Http\Controllers\PrinterServiceController;

Route::group(['prefix' => 'file-sender/v1'], function () {
    Route::post('/check-access', [FileSenderController::class, 'checkAccess'])->name('file-sender.check-access');
    Route::post('/download-file', [FileSenderController::class, 'downloadFile'])->name('file-sender.download-file');
    Route::post('/upload-file', [FileSenderController::class, 'uploadFile'])->middleware('auth:sanctum')->name('file-sender.upload-file');
});

Route::group(['prefix' => 'bitdefender'], function () {
    Route::get('/callback', [GravityZoneController::class, 'handle'])->name('bitdefender.callback.handle.get');
    Route::post('/callback', [GravityZoneController::class, 'handle'])->name('bitdefender.callback.handle');
});

Route::group(['prefix' => 'v1', 'middleware' => 'auth:sanctum'], function () {
    Route::post('/generate', [GenerateController::class, 'generate']);

    Route::group(['prefix' => 'printers'], function () {
        Route::get('/models/{brand}', [PrinterServiceController::class, 'getModels']);
    });

    Route::post('/subscriptions', [UsageController::class, 'storeSubscription']);

    Route::group(['prefix' => 'usage'], function () {
        Route::get('/companies', [UsageController::class, 'getCompanies']);
        Route::get('/{company}/{month?}/{year?}', [UsageController::class, 'getCompanyUsage']);
        Route::post('/sync', [UsageController::class, 'syncUsage']);
    });

    Route::group(['prefix' => 'notifications'], function () {
        Route::get('/filter-options', [NotificationsController::class, 'getFilterOptions']);

        Route::post('/{notification}/quarantine-file', [NotificationsController::class, 'quarantineFile']);
        Route::post('/{notification}/uninstall-endpoint', [NotificationsController::class, 'uninstallEndpoint']);
        Route::get('/{notification}/quarantine-items', [NotificationsController::class, 'getQuarantineItemsList']);
        Route::post('/{notification}/remove-quarantine-items', [NotificationsController::class, 'removeQuarantineItems']);

        Route::get('/', [NotificationsController::class, 'getNotifications']);
    });

    Route::group(['prefix' => 'endpoints'], function () {
        Route::get('/filter-options', [EndpointsController::class, 'getFilterOptions']);

        Route::get('/', [EndpointsController::class, 'getEndpoints']);
        Route::get('/{endpointId}', [EndpointsController::class, 'getEndpointDetails']);

        Route::post('/{endpointId}/uninstall', [EndpointsController::class, 'uninstallEndpoint']);
        Route::get('/{endpointId}/quarantine-items', [EndpointsController::class, 'getQuarantineItemsList']);
        Route::post('/{endpointId}/remove-quarantine-items', [EndpointsController::class, 'removeQuarantineItems']);
    });

});


