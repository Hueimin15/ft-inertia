<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', fn () => redirect('/login'));

// Login
Route::get('/login', fn () => Inertia::render('Login'))->name('login');

// Staff
Route::get('/home', fn () => Inertia::render('WelcomePanel'))->name('home');
Route::get('/home/request/new', fn () => Inertia::render('RequestNew'),);
Route::get('/home/requests/my', fn () => Inertia::render('RequestsMy'));

// Staff 子分類
Route::get('/home/request/new/ppe', fn () => Inertia::render('RequestNew', ['presetTab' => 'ppe']));
Route::get('/home/request/new/stationery', fn () => Inertia::render('RequestNew', ['presetTab' => 'stationery']));
Route::get('/home/request/new/sewing', fn () => Inertia::render('RequestNew', ['presetTab' => 'sewing']));

// Reviewer
Route::prefix('/home/reviewer')->group(function () {
    Route::get('/', fn () => Inertia::render('WelcomePanel'))->name('reviewer.home');
    Route::get('/request/new', fn () => Inertia::render('RequestNew'));
    Route::get('/approvals', fn () => Inertia::render('Approval'));
    Route::get('/history', fn () => Inertia::render('History'));
    Route::get('/requests/my', fn () => Inertia::render('RequestsMy'));
});

// Deliver
Route::prefix('/home/deliver')->group(function () {
    Route::get('/', fn () => Inertia::render('WelcomePanel'))->name('deliver.home');
    Route::get('/approvals', fn () => Inertia::render('Approval'));
    Route::get('/todo', fn () => Inertia::render('DeliverTodo'));
    Route::get('/inbound', fn () => Inertia::render('DeliverInbound'));
    Route::get('/history', fn () => Inertia::render('History'));
});

Route::get('/403', fn () => Inertia::render('Errors/Forbidden', ['message' => '權限不足']))->name('403');
Route::fallback(fn () => redirect('/login'));
