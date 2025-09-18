<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;




route::get('/home',[AdminController::class,'index'])->name('home');
