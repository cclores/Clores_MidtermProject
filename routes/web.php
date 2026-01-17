<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\TrashController;
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');
Route::get('/home', function () {
    return redirect()->route('dashboard');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [MenuItemController::class, 'index'])->name('dashboard');
    Route::post('/menu-items', [MenuItemController::class, 'store'])->name('menu-items.store');
    Route::put('/menu-items/{menuItem}', [MenuItemController::class, 'update'])->name('menu-items.update');
    Route::delete('/menu-items/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu-items.destroy');
    Route::get('/menu-items/export/pdf', [MenuItemController::class, 'exportPdf'])->name('menu-items.export-pdf');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::post('/trash/menu-items/{id}/restore', [TrashController::class, 'restoreMenuItem'])->name('trash.menu-items.restore');
    Route::delete('/trash/menu-items/{id}/force', [TrashController::class, 'forceDeleteMenuItem'])->name('trash.menu-items.force-delete');
    Route::post('/trash/categories/{id}/restore', [TrashController::class, 'restoreCategory'])->name('trash.categories.restore');
    Route::delete('/trash/categories/{id}/force', [TrashController::class, 'forceDeleteCategory'])->name('trash.categories.force-delete');

    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('profile', Profile::class)->name('profile');
        Route::get('password', Password::class)->name('password');
        Route::get('appearance', Appearance::class)->name('appearance');
    });
});

require __DIR__.'/auth.php';
