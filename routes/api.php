<?php

use App\Http\Controllers\Api\{PriceCalculationController};
use App\Http\Controllers\API\V1\ClientController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('price/calculate', [PriceCalculationController::class, 'calculate']);

});



Route::middleware('auth:sanctum')->prefix('v1')->name('api.')->group(function () {
    Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    // Аватар
    Route::post('clients/{client}/avatar', [ClientController::class, 'uploadAvatar'])->name('clients.uploadAvatar');
    Route::delete('clients/{client}/avatar', [ClientController::class, 'deleteAvatar'])->name('clients.deleteAvatar');

    // Доступность
    Route::get('clients/{client}/availabilities', [ClientController::class, 'availabilities'])->name('clients.availabilities');

    // Архив
    Route::get('clients/archived', [ClientController::class, 'archived'])->name('clients.archived');

    // Мета формы
    Route::get('clients/form-meta', [ClientController::class, 'formMeta'])->name('clients.formMeta');

    // Массовые операции
    Route::delete('clients/bulk', [ClientController::class, 'bulkDestroy'])->name('clients.bulkDestroy');
    Route::patch('clients/restore', [ClientController::class, 'restore'])->name('clients.restore');
    Route::patch('clients/restore-bulk', [ClientController::class, 'bulkRestore'])->name('clients.restoreBulk');
    Route::delete('clients/force', [ClientController::class, 'forceDestroy'])->name('clients.forceDestroy');
    Route::delete('clients/force-bulk', [ClientController::class, 'bulkForceDestroy'])->name('clients.forceDestroyBulk');
    Route::apiResource('clients', ClientController::class)->except(['destroy']);
});


