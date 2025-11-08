<?php

use Livewire\Volt\Volt;
use App\Livewire\Roles\EditRole;
use App\Livewire\Roles\ListRoles;
use App\Livewire\Tasks\ListTasks;
use App\Livewire\Users\ListUsers;
use App\Livewire\Roles\CreateRole;
use Illuminate\Support\Facades\Route;
use App\Livewire\Categories\ListCategories;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Route::get('/users', ListUsers::class)->name('users.index');
    Route::get('/roles', ListRoles::class)->name('roles.index');
    Route::get('/categories', ListCategories::class)->name('categories.index');
    Route::get('/tasks', ListTasks::class)->name('tasks.index');
    Route::get('/create-role', CreateRole::class)->name('create-role');
    Route::get('/edit-role/{role}', EditRole::class)->name('edit-role');
});

require __DIR__.'/auth.php';
