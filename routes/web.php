<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CardController;

Route::get('/',[CardController::class, 'index'])->name('card.index');

Route::get('/hello',function(){
    return "Hello isus";
});

Route::get('/card/{to}/{from}',[CardController::class,'show'])->name('card.show');
