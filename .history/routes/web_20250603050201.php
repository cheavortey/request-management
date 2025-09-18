<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminController;

rou



route::get('/home',[AdminController::class,'index'])->name('home');
