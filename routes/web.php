<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\CashRegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PresentationController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/login', [LoginController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Caja
    Route::prefix('caja')->name('caja.')->group(function () {
        Route::get('/', [CashRegisterController::class, 'index'])->name('index');
        Route::post('/abrir', [CashRegisterController::class, 'open'])->name('open');
        Route::post('/cerrar', [CashRegisterController::class, 'close'])->name('close');
        Route::get('/historial', [CashRegisterController::class, 'history'])->name('history');
    });

    // Ventas / POS
    Route::get('/pos', [OrderController::class, 'pos'])->name('pos');
    Route::resource('ordenes', OrderController::class);
    Route::post('/ordenes/{ordene}/enviar-cocina', [OrderController::class, 'sendToKitchen'])->name('ordenes.sendToKitchen');
    Route::post('/ordenes/{ordene}/cancelar', [OrderController::class, 'cancel'])->name('ordenes.cancel');
    Route::get('/ordenes/{ordene}/ticket-cocina', [OrderController::class, 'kitchenTicket'])->name('ordenes.kitchenTicket');

    // Facturación
    Route::get('/facturas/{factura}', [InvoiceController::class, 'show'])->name('facturas.show');
    Route::get('/facturas/{factura}/imprimir', [InvoiceController::class, 'print'])->name('facturas.print');
    Route::post('/ordenes/{orden}/facturar', [InvoiceController::class, 'store'])->name('facturas.store');

    // Cocina
    Route::get('/cocina', [KitchenController::class, 'index'])->name('cocina.index');
    Route::get('/cocina/ordenes', [KitchenController::class, 'orders'])->name('cocina.orders');
    Route::post('/cocina/items/{item}/listo', [KitchenController::class, 'markReady'])->name('cocina.markReady');
    Route::post('/cocina/ordenes/{orden}/lista', [KitchenController::class, 'markOrderReady'])->name('cocina.markOrderReady');

    // Productos
    Route::resource('productos', ProductController::class);
    Route::resource('categorias', CategoryController::class);
    Route::resource('presentaciones', PresentationController::class);

    // Mesas
    Route::post('/mesas/{mesa}/liberar', [MesaController::class, 'release'])->name('mesas.release');
    Route::resource('mesas', MesaController::class);

    // Clientes
    Route::get('/clientes/buscar', [CustomerController::class, 'search'])->name('clientes.search');
    Route::resource('clientes', CustomerController::class);

    // Reportes
    Route::get('/reportes', [ReportController::class, 'index'])->name('reportes.index');
    Route::get('/reportes/ventas', [ReportController::class, 'sales'])->name('reportes.sales');
    Route::get('/reportes/productos', [ReportController::class, 'products'])->name('reportes.products');
    Route::get('/reportes/exportar', [ReportController::class, 'export'])->name('reportes.export');

    // Gastos
    Route::get('/gastos/estado-cuenta', [ExpenseController::class, 'statement'])->name('gastos.statement');
    Route::resource('gastos', ExpenseController::class);

    // Seguridad / Usuarios
    Route::resource('usuarios', UserController::class);

    // API endpoints for AJAX
    Route::prefix('api')->name('api.')->group(function () {
        Route::get('/productos', [ProductController::class, 'apiIndex'])->name('productos');
        Route::get('/mesas', [MesaController::class, 'apiIndex'])->name('mesas');
        Route::get('/clientes/buscar', [CustomerController::class, 'search'])->name('clientes.search');
        Route::get('/ordenes/{ordene}/items', [OrderController::class, 'getItems'])->name('ordenes.items');
        Route::post('/ordenes/{ordene}/items', [OrderController::class, 'addItem'])->name('ordenes.addItem');
        Route::delete('/order-items/{item}', [OrderController::class, 'removeItem'])->name('items.remove');
        Route::patch('/order-items/{item}/qty', [OrderController::class, 'updateItemQty'])->name('items.qty');
    });
});
