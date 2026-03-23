<?php

use App\Http\Controllers\Bookcontroller;
use App\Http\Controllers\ReviewControler;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('books.index');
});

Route::resource('books',Bookcontroller::class)
->only(['index','show']);

Route::resource('books.reviews',ReviewControler::class)
->scoped(['review'=>'book'])
->only(['create','store']);
