<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Student\DashboardController;
use App\Http\Controllers\Student\MenuController;
use App\Http\Controllers\Student\OrderController;
use App\Http\Controllers\Student\PaymentController;
use App\Http\Controllers\Student\TokenController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\MessMenuController;
use App\Http\Controllers\Admin\TimeSlotController;
use App\Http\Controllers\Admin\OrderManagementController;
use App\Http\Controllers\Admin\StudentManagementController;

// Public
Route::get('/', function () { return view('welcome'); });

// Student Auth
Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('register');
Route::post('/register', [StudentAuthController::class, 'register']);
Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [StudentAuthController::class, 'login']);
Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');

// Student Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('profile.update');

// Menu
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/menu/today', [MenuController::class, 'today'])->name('menu.today');

// Orders
Route::get('/order', [OrderController::class, 'index'])->name('order.index');
Route::get('/order/create', [OrderController::class, 'create'])->name('order.create');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
Route::get('/order/{id}/cancel', [OrderController::class, 'cancel'])->name('order.cancel');
Route::get('/slots/availability', [OrderController::class, 'checkSlots'])->name('slots.availability');

// Payment
Route::get('/payment/{orderId}', [PaymentController::class, 'show'])->name('payment.show');
Route::post('/payment/{orderId}/process', [PaymentController::class, 'process'])->name('payment.process');
Route::get('/payment/{orderId}/success', [PaymentController::class, 'success'])->name('payment.success');
Route::post('/mess-balance/topup', [PaymentController::class, 'topUpBalance'])->name('balance.topup');

// Token / QR
Route::get('/token/{orderId}', [TokenController::class, 'show'])->name('token.show');
Route::get('/token/{orderId}/download', [TokenController::class, 'download'])->name('token.download');

// Admin Auth
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Dashboard
Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

// Admin Menu Management
Route::get('/admin/menu', [MessMenuController::class, 'index'])->name('admin.menu.index');
Route::get('/admin/menu/create', [MessMenuController::class, 'create'])->name('admin.menu.create');
Route::post('/admin/menu', [MessMenuController::class, 'store'])->name('admin.menu.store');
Route::get('/admin/menu/{id}/edit', [MessMenuController::class, 'edit'])->name('admin.menu.edit');
Route::put('/admin/menu/{id}', [MessMenuController::class, 'update'])->name('admin.menu.update');
Route::delete('/admin/menu/{id}', [MessMenuController::class, 'destroy'])->name('admin.menu.destroy');

// Admin Time Slots
Route::get('/admin/slots', [TimeSlotController::class, 'index'])->name('admin.slots.index');
Route::get('/admin/slots/create', [TimeSlotController::class, 'create'])->name('admin.slots.create');
Route::post('/admin/slots', [TimeSlotController::class, 'store'])->name('admin.slots.store');
Route::get('/admin/slots/{id}/edit', [TimeSlotController::class, 'edit'])->name('admin.slots.edit');
Route::put('/admin/slots/{id}', [TimeSlotController::class, 'update'])->name('admin.slots.update');
Route::delete('/admin/slots/{id}', [TimeSlotController::class, 'destroy'])->name('admin.slots.destroy');

// Admin Orders
Route::get('/admin/orders', [OrderManagementController::class, 'index'])->name('admin.orders.index');
Route::get('/admin/orders/{id}', [OrderManagementController::class, 'show'])->name('admin.orders.show');
Route::put('/admin/orders/{id}/status', [OrderManagementController::class, 'updateStatus'])->name('admin.orders.status');
Route::get('/admin/orders/{id}/verify', [OrderManagementController::class, 'verifyToken'])->name('admin.orders.verify');

// Admin Students
Route::get('/admin/students', [StudentManagementController::class, 'index'])->name('admin.students.index');
Route::get('/admin/students/{id}', [StudentManagementController::class, 'show'])->name('admin.students.show');
Route::put('/admin/students/{id}/balance', [StudentManagementController::class, 'updateBalance'])->name('admin.students.balance');