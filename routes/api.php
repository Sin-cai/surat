<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiController;

Route::Post("register", [ApiController::class, "register"]);
Route::Post("login", [ApiController::class, "login"]);
