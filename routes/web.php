<?php

use App\Http\Controllers\ClientAvailabilityController;
use App\Http\Controllers\DiscountController;
use App\Http\Controllers\PriceCalculationController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ServiceGroupController;
use App\Http\Controllers\Upload\AvatarController;
use App\Http\Controllers\UserMasterServiceController;
use App\Services\TranslationService;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'translations' => TranslationService::forWelcomePage(),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard', [
        'translations' => TranslationService::forDashboardPage(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    // Категории услуг — полный resource
    Route::delete('/service-groups/{ids}/bulk/force', [ServiceGroupController::class, 'bulkForceDelete'])
        ->name('service-groups.bulk.force');

    Route::resource('service-groups', ServiceGroupController::class)
        ->except(['show']);

    // Услуги — полный resource + доп. маршруты
    Route::post('services/{service}/schedules', [ServiceController::class, 'storeSchedule'])
        ->name('services.schedules.store');

    Route::delete('services/schedules/{schedule}', [ServiceController::class, 'destroySchedule'])
        ->name('services.schedules.destroy');
    Route::resource('services', ServiceController::class)
        ->except(['show']);

    Route::get('services/{id}/history', [ServiceController::class, 'history'])
        ->name('services.history');
    Route::get('services/for-master', [ServiceController::class, 'masterPricing'])
        ->name('services.master-pricing');

    // Аватары
    Route::post('/upload', [AvatarController::class, 'store'])
        ->name('avatars.upload');

    Route::delete('/destroy', [AvatarController::class, 'destroy'])
        ->name('avatars.destroy');

    // ИСПРАВЛЕНО: user-master-services — только store/update/destroy.
    // index/create/edit/show не нужны — страница цен мастеров
    // находится внутри services/for-master.
    Route::resource('user-master-services', UserMasterServiceController::class)
        ->only(['store', 'update', 'destroy']);

    // Скидки — полный resource
    Route::resource('discounts', DiscountController::class)
        ->except(['show']);

    // Доступность клиентов — полный resource
    Route::delete('client-availabilities/bulk-destroy', [ClientAvailabilityController::class, 'bulkDestroy'])
        ->name('client-availabilities.bulk-destroy');

    Route::resource('client-availabilities', ClientAvailabilityController::class)
        ->except(['show']);

    // Калькулятор — только страница (GET)
    Route::get('price/calculate', [PriceCalculationController::class, 'calculate'])
        ->name('price.calculate');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/company.php';
require __DIR__.'/user.php';
require __DIR__.'/branch.php';
require __DIR__.'/client.php';
