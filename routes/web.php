<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\ComproRoleController;
use App\Http\Controllers\ComproUserPermissionController;
use App\Http\Controllers\ComproModulController;
use App\Http\Controllers\ComproUserController;

// ===================== AUTH =====================
Route::prefix('admin')->group(function () {

    // LOGIN & LOGOUT
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Hanya bisa diakses jika sudah login
    Route::middleware(['admin.auth'])->group(function () {

        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        Route::get('/users', [ComproUserController::class, 'index'])->name('admin.users');
        Route::post('/users', [ComproUserController::class, 'store'])->name('admin.users.store');
        Route::put('/users/{id}', [ComproUserController::class, 'update'])->name('admin.users.update');
        Route::delete('/users/{id}', [ComproUserController::class, 'destroy'])->name('admin.users.destroy');

        Route::get('/roles', [ComproRoleController::class, 'index'])->name('admin.roles');
        Route::post('/roles', [ComproRoleController::class, 'store'])->name('admin.roles.store');
        Route::put('/roles/{id}', [ComproRoleController::class, 'update'])->name('admin.roles.update');
        Route::delete('/roles/{id}', [ComproRoleController::class, 'destroy'])->name('admin.roles.destroy');

        Route::get('/permissions', [ComproUserPermissionController::class, 'index'])->name('admin.permissions');
        Route::get('/permissions/{id}/edit', [ComproUserPermissionController::class, 'edit'])->name('admin.permissions.edit');
        Route::put('/permissions/{id}', [ComproUserPermissionController::class, 'update'])->name('admin.permissions.update');

        Route::get('/modules', [AdminController::class, 'modules'])->name('admin.modules');

        Route::get('/{modul}', function ($modul) {
            $viewPath = 'admin.' . $modul . '.index';
            if (view()->exists($viewPath)) {
                return view($viewPath);
            }
            abort(404, 'Halaman tidak ditemukan');
        })
            ->where('modul', '[a-zA-Z0-9-_]+')
            ->middleware('check.module.access');
    });
});


// ===================== DEFAULT REDIRECT =====================
Route::get('/', function () {
    return redirect()->route('admin.login');
});
