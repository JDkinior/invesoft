<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuickAuditController;
use App\Http\Controllers\AnalyticsController;

// Página de bienvenida (landing page pública)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Rutas públicas (sin autenticación)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:3,10')->name('register.post');
});

// Rutas de verificación de email (acceso para usuarios no verificados)
Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
Route::get('/email/verify-link', [AuthController::class, 'showVerificationLink'])->name('verification.link');
Route::get('/email/verify/{email}/{token}', [EmailVerificationController::class, 'verify'])->name('email.verify');
Route::post('/email/resend', [EmailVerificationController::class, 'resend'])->middleware('throttle:3,10')->name('verification.resend');

// Logout (pública)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rutas protegidas (requieren autenticación)
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/flow-data', [DashboardController::class, 'flowData'])->name('dashboard.flow-data');
    Route::get('/dashboard/search-suggestions', [DashboardController::class, 'searchSuggestions'])->name('dashboard.search-suggestions');
    Route::get('/ai-limit', [\App\Http\Controllers\AuditController::class, 'aiLimit'])->name('audits.ai-limit');

    // Inventory Routes
    Route::resource('inventory', \App\Http\Controllers\InventoryController::class)
        ->parameters(['inventory' => 'product']);
    Route::post('/inventory/{product}/movements', [\App\Http\Controllers\InventoryController::class, 'storeMovement'])
        ->name('inventory.movements.store');

    // Procurement Routes
    Route::prefix('procurement')->name('procurement.')->group(function () {
        Route::get('/', [\App\Http\Controllers\PurchaseOrderController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\PurchaseOrderController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\PurchaseOrderController::class, 'store'])->name('store');
        Route::get('/{order}/edit', [\App\Http\Controllers\PurchaseOrderController::class, 'edit'])->name('edit');
        Route::put('/{order}', [\App\Http\Controllers\PurchaseOrderController::class, 'update'])->name('update');
        Route::post('/{order}/mark-received', [\App\Http\Controllers\PurchaseOrderController::class, 'markAsReceived'])->name('mark-received');
        Route::post('/{order}/cancel', [\App\Http\Controllers\PurchaseOrderController::class, 'cancel'])->name('cancel');
        Route::delete('/{order}', [\App\Http\Controllers\PurchaseOrderController::class, 'destroy'])->name('destroy');
    });

    // Auditoría rápida (Admin y Supervisor)
    Route::middleware(['role:admin_empresa,supervisor'])->group(function () {
        Route::get('/quick-audit', [QuickAuditController::class, 'preview'])->name('quick-audit.preview');
        Route::post('/quick-audit/execute', [QuickAuditController::class, 'execute'])->name('quick-audit.execute');
        Route::post('/quick-audit/assistant', [QuickAuditController::class, 'assistant'])->middleware('throttle:10,1')->name('quick-audit.assistant');
        Route::post('/quick-audit/assistant/execute', [QuickAuditController::class, 'executeAiPlan'])->name('quick-audit.assistant.execute');
        Route::post('/quick-audit/assistant/clear', [QuickAuditController::class, 'clearAiPlan'])->name('quick-audit.assistant.clear');
        Route::post('/quick-audit/assistant/clear-conversation', [QuickAuditController::class, 'clearAiConversation'])->name('quick-audit.assistant.clear-conversation');
    });

    // Rutas protegidas solo para Admin de Empresa
    Route::middleware(['role:admin_empresa'])->group(function () {
        // Gestión de usuarios
        Route::resource('users', UserManagementController::class);
        Route::resource('categories', \App\Http\Controllers\CategoryController::class);

        // Auditoría (Admin solamente)
        Route::get('/audits', [\App\Http\Controllers\AuditController::class, 'index'])->name('audits.index');
        Route::get('/audits/export', [\App\Http\Controllers\AuditController::class, 'export'])->middleware('throttle:20,1')->name('audits.export');

        // Analítica (Admin solamente)
        Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    });
});

