<?php

use Illuminate\Support\Facades\Route;
use Larawise\Dashify\Dashify;

Dashify::router()->group(function () {
    Route::get('/', function () {
       return view('welcome');
    });
});
