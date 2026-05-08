<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::group(["middleware" => "auth"], function (){
    Route::apiResource("alertas", "App\Http\Controllers\APIAlertaController");
});
