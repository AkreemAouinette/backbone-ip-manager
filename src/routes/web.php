<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RouterDeviceController;
use App\Http\Controllers\IpBlockController;
use App\Http\Controllers\BackboneLinkController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::redirect('/', '/routers');

Route::middleware('auth')->group(function () {

    // =========================
    // Routeurs
    // =========================

    Route::get('/routers', [RouterDeviceController::class, 'index'])
        ->name('routers.index');

    Route::get('/routers/create', [RouterDeviceController::class, 'create'])
        ->name('routers.create');

    Route::post('/routers', [RouterDeviceController::class, 'store'])
        ->name('routers.store');

    Route::get('/routers/import', [RouterDeviceController::class, 'importForm'])
        ->name('routers.import.form');

    Route::post('/routers/import', [RouterDeviceController::class, 'import'])
        ->name('routers.import');

    Route::get('/routers/{router}/edit', [RouterDeviceController::class, 'edit'])
        ->name('routers.edit');

    Route::put('/routers/{router}', [RouterDeviceController::class, 'update'])
        ->name('routers.update');

    Route::delete('/routers/{router}', [RouterDeviceController::class, 'destroy'])
        ->name('routers.destroy');

    // =========================
    // Blocs IPv4
    // =========================

    Route::get('/ip-blocks', [IpBlockController::class, 'index'])
        ->name('ip-blocks.index');

    Route::get('/ip-blocks/create', [IpBlockController::class, 'create'])
        ->name('ip-blocks.create');

    Route::post('/ip-blocks', [IpBlockController::class, 'store'])
        ->name('ip-blocks.store');

    Route::get('/ip-blocks/{ipBlock}', [IpBlockController::class, 'show'])
        ->name('ip-blocks.show');

    Route::delete('/ip-blocks/{ipBlock}', [IpBlockController::class, 'destroy'])
        ->name('ip-blocks.destroy');

    // =========================
    // Liaisons Backbone
    // =========================

    Route::get('/backbone-links', [BackboneLinkController::class, 'index'])
        ->name('backbone-links.index');

    Route::get('/backbone-links/create', [BackboneLinkController::class, 'create'])
        ->name('backbone-links.create');

    Route::post('/backbone-links', [BackboneLinkController::class, 'store'])
        ->name('backbone-links.store');

    Route::get('/backbone-links/{backboneLink}', [BackboneLinkController::class, 'show'])
        ->name('backbone-links.show');

    Route::delete('/backbone-links/{backboneLink}', [BackboneLinkController::class, 'destroy'])
        ->name('backbone-links.destroy');


   // =========================
// Utilisateurs
// =========================

// =========================
// Administration - Utilisateurs
// =========================

Route::middleware('admin')->group(function () {

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

});
    // =========================
    // Profil
    // =========================

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
