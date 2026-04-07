<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fashion', function () {
    return 'FashionMart 🔥';
});

/**
 * @review: Общие замечания будут тут
 * - При добавлении продукта нельзя добавить категорию и теги.
 * - - Видимо вы их создавали сам через БД, но в тестовых проектах нужно писать seeder
 * - - Сидеры так же на клиентов и продукты нужны
 * - Нет пакетов debugbar (https://github.com/fruitcake/laravel-debugbar) и ide-helper (https://github.com/barryvdh/laravel-ide-helper)
 * - Если удалить клиента, у которого есть товары, то товары переходят на другого клиента, это неправильно. Нужно исправить.
 * - - Какие решения предложите? Ничего менять пока не нужно
 */


Route::get('/client', [ClientController::class, 'index'])->name('client.index');
Route::get('/client/create', [ClientController::class, 'create'])->name('client.create');
Route::post('/client', [ClientController::class, 'store'])->name('client.store');
Route::get('/client/{client}', [ClientController::class, 'show'])->name('client.show');
Route::get('/client/{client}/edit', [ClientController::class, 'edit'])->name('client.edit');
Route::patch('/client/{client}', [ClientController::class, 'update'])->name('client.update');
Route::delete('/client/{client}', [ClientController::class, 'destroy'])->name('client.delete');

Route::get('/products', [ProductController::class, 'index'])->name('product.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('product.create');
Route::post('/products', [ProductController::class, 'store'])->name('product.store');
Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
Route::patch('/products/{product}', [ProductController::class, 'update'])->name('product.update');
Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('product.destroy');

Route::get('/main', [MainController::class, 'main'])->name('main.index');
