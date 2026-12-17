<?php

use App\Http\Controllers\ItemsController;
use Illuminate\Support\Facades\Route;

// Bagian A: halaman latihan Bootstrap
Route::get('/latihan', function () {
    return view('latihan');            // resources/views/latihan.blade.php
});

// Bagian B: website Toko Buku LnT (pakai Blade)
Route::get('/', function () {
    return view('home');               // resources/views/home.blade.php
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

// Nerima kiriman form contact (buat demo @csrf)
Route::post('/contact', function () {
    return 'Pesan kamu udah kekirim! Makasih ya 🙌';
});

//CRUD
Route::get("/items", [ItemsController::class, "index"]);
Route::get("/items/create", [ItemsController::class, "create"]);
Route::post("/items/create", [ItemsController::class, "createItemHandler"]);
Route::get("/items/update/{id}", [ItemsController::class, "update"]);
Route::put("/items/update/{id}", [ItemsController::class, "updateItemHandler"]);
Route::delete("/items/delete/{id}", [ItemsController::class, "deleteItemHandler"]);

// Sesi 6: Database Relationship
Route::get("/categories", [ItemsController::class, "categories"]);
Route::get("/items/detail/{id}", [ItemsController::class, "detail"]);
