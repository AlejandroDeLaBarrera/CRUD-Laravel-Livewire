<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Products\Index;
use App\Livewire\Products\Create;
use App\Livewire\Products\Update;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

Route::get('products', Index::class)->name('product.index');
Route::get('products/create', Create::class)->name('product.create');
Route::get('products/{product}/edit', Update::class)->name('product.edit');


require __DIR__.'/settings.php';