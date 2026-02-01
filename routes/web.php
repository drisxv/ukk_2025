<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware(["auth"])->group(function () {
    Route::get("/user", [UserController::class, "index"]);
    Route::get("/", function () {
        return view("welcome");
    });
    Route::get("/welcome", function () {
        return view("welcome");
    });
    Route::get("/home", function () {
        return view("home");
    });
});
