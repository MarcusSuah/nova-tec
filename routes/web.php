<?php

use Livewire\Volt\Volt;
use Laravel\Fortify\Features;
use App\Livewire\Admin\HeroManager;
use App\Livewire\Admin\AboutManager;
use App\Livewire\Admin\StatsManager;
use App\Livewire\Admin\ClientManager;
use Illuminate\Support\Facades\Route;
use App\Livewire\Admin\SettingsManager;
use App\Http\Controllers\HomeController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('home', [HomeController::class, 'index'])->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


    // Admin Routes (add your authentication middleware)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/about-sections', AboutManager::class)->name('about.index');
    Route::get('/client-manager', ClientManager::class)->name('clients.index');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    // Settings Manager
    Route::get('/admin/settings', SettingsManager::class)->name('admin.settings');
    Route::get('/admin/hero-manager', HeroManager::class)->name('admin.hero');
    Route::get('admin/stats-manager', StatsManager::class)->name('admin.stats-manager');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});

require __DIR__.'/auth.php';
