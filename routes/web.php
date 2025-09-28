<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\MaintenanceRequestController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Contractor\ContractorDashboardController;
use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout']);

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        $user = auth()->user();
        switch ($user->role_id) {
            case 'Admin': return redirect('/admin/dashboard');
            case 'Property Manager': return redirect('/manager/dashboard');
            case 'Contractor': return redirect('/contractor/dashboard');
            case 'Tenant': return redirect('/tenant/dashboard');
            default: return redirect('/dashboard');
        }
    });
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::prefix('admin')->middleware(['role:Admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::get('/roles', [RoleController::class, 'index'])->name('roles.index');
        Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create');
        Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
        Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
        Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
        Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy');
    });

    // Property Manager Routes
    Route::prefix('manager')->middleware(['role:Property Manager'])->group(function () {
        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('manager.dashboard');
        Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
        Route::get('/properties/create', [PropertyController::class, 'create'])->name('properties.create');
        Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
        Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
        Route::put('/properties/{property}', [PropertyController::class, 'update'])->name('properties.update');
        Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])->name('properties.destroy');
        Route::get('/units', [UnitController::class, 'index'])->name('units.index');
        Route::get('/units/create', [UnitController::class, 'create'])->name('units.create');
        Route::post('/units', [UnitController::class, 'store'])->name('units.store');
        Route::get('/units/{unit}/edit', [UnitController::class, 'edit'])->name('units.edit');
        Route::put('/units/{unit}', [UnitController::class, 'update'])->name('units.update');
        Route::delete('/units/{unit}', [UnitController::class, 'destroy'])->name('units.destroy');
        Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');
        Route::get('/assets/get-units/{propertyId}', [AssetController::class, 'getUnitsByProperty'])->name('assets.get-units');
    });

    Route::prefix('contractor')->middleware(['role:Contractor'])->group(function () {
        Route::get('/dashboard', [ContractorDashboardController::class, 'index'])->name('contractor.dashboard');
    });

    Route::prefix('tenant')->middleware(['role:Tenant'])->group(function () {
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('tenant.dashboard');
        Route::get('/requests/create', [TenantDashboardController::class, 'createRequest'])->name('tenant.requests.create');
    });

    Route::get('/maintenance-requests', [MaintenanceRequestController::class, 'index'])->name('maintenance-requests.index');
    Route::get('/maintenance-requests/create', [MaintenanceRequestController::class, 'create'])->name('maintenance-requests.create');
    Route::post('/maintenance-requests', [MaintenanceRequestController::class, 'store'])->name('maintenance-requests.store');
    Route::get('/maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'show'])->name('maintenance-requests.show');
    Route::get('/maintenance-requests/{maintenanceRequest}/edit', [MaintenanceRequestController::class, 'edit'])->name('maintenance-requests.edit');
    Route::put('/maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'update'])->name('maintenance-requests.update');
    Route::delete('/maintenance-requests/{maintenanceRequest}', [MaintenanceRequestController::class, 'destroy'])->name('maintenance-requests.destroy');
    
    // Additional actions
    Route::post('/maintenance-requests/{maintenanceRequest}/triaged', [MaintenanceRequestController::class, 'markAsTriaged'])->name('maintenance-requests.triaged');
    Route::post('/maintenance-requests/{maintenanceRequest}/completed', [MaintenanceRequestController::class, 'markAsCompleted'])->name('maintenance-requests.completed');
    Route::post('/maintenance-requests/{maintenanceRequest}/closed', [MaintenanceRequestController::class, 'markAsClosed'])->name('maintenance-requests.closed');
    
    // Attachment routes
    Route::post('/maintenance-requests/{maintenanceRequest}/attachments', [MaintenanceRequestController::class, 'storeAttachment'])->name('maintenance-requests.attachments.store');
    Route::delete('/attachments/{attachment}', [MaintenanceRequestController::class, 'destroyAttachment'])->name('attachments.destroy');
    
    // AJAX routes for dynamic loading
    Route::get('/maintenance-requests/get-units/{propertyId}', [MaintenanceRequestController::class, 'getUnitsByProperty'])->name('maintenance-requests.get-units');
    Route::get('/maintenance-requests/get-assets/{unitId}', [MaintenanceRequestController::class, 'getAssetsByUnit'])->name('maintenance-requests.get-assets');
});