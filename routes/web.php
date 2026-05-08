<?php

use Illuminate\Support\Facades\Route;

//Rutas normales

Route::get('/', function () {
    return redirect()->route("alertas.index");
});

Auth::routes(["register" => false, "reset" => false]);

Route::resource("alertas", "App\Http\Controllers\AlertaController")->only("index");
Route::group(["middleware" => "auth"], function () {
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::resource("estados", "App\Http\Controllers\EstadoController");
    Route::get("alertas/reporte", "App\Http\Controllers\AlertaController@reporte")->name("alertas.reporte");
    Route::get("misalertas", "App\Http\Controllers\AlertaController@index_misalertas")->name("alertas.misalertas");
    Route::resource("alertas", "App\Http\Controllers\AlertaController")->except("index");
    Route::get("users/{user}/password", "App\Http\Controllers\UserController@password_edit")->name("user.password_edit");
    Route::put("users/{user}/password", "App\Http\Controllers\UserController@password_update")->name("user.password_update");
    Route::resource("users", "App\Http\Controllers\UserController");
    Route::resource("roles", "App\Http\Controllers\RoleController");
});

Route::get("login/google/redirect", "App\Http\Controllers\GoogleLoginController@redirect")->name("login.google.redirect");
Route::get("login/google/callback", "App\Http\Controllers\GoogleLoginController@callback")->name("login.google.callback");
