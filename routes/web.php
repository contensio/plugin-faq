<?php

use Contensio\Faq\Http\Controllers\Admin\FaqController;
use Illuminate\Support\Facades\Route;

Route::prefix(config('contensio.route_prefix', 'account'))
    ->middleware(['web', 'contensio.auth', 'contensio.admin'])
    ->group(function () {
        Route::get('/faq',              [FaqController::class, 'index'])  ->name('contensio-faq.index');
        Route::get('/faq/create',       [FaqController::class, 'create']) ->name('contensio-faq.create');
        Route::post('/faq',             [FaqController::class, 'store'])  ->name('contensio-faq.store');
        Route::get('/faq/{id}/edit',    [FaqController::class, 'edit'])   ->name('contensio-faq.edit');
        Route::put('/faq/{id}',         [FaqController::class, 'update']) ->name('contensio-faq.update');
        Route::delete('/faq/{id}',      [FaqController::class, 'destroy'])->name('contensio-faq.destroy');
    });
