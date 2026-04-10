<?php
use App\Http\Controllers\operacionescontroller;
use Illuminate\Support\Facades\Route;
// Operaciones Básicas
Route::get('/sumar/{n1}/{n2}', [operacionescontroller::class, 'sumar']);
Route::get('/restar/{n1}/{n2}', [operacionescontroller::class, 'restar']);
Route::get('/multiplicar/{n1}/{n2}', [operacionescontroller::class, 'multiplicar']);
Route::get('/dividir/{n1}/{n2}', [operacionescontroller::class, 'dividir']);
// Áreas de Figuras
Route::get('/area/cuadrado/{a}', [operacionescontroller::class, 'cuadrado']);
Route::get('/area/rectangulo/{b}/{a}', [operacionescontroller::class, 'rectangulo']);
Route::get('/area/triangulo/{b}/{h}', [operacionescontroller::class, 'triangulo']);
Route::get('/area/circulo/{r}', [operacionescontroller::class, 'circulo']);
Route::get('/area/trapecio/{b}/{a}/{h}', [operacionescontroller::class, 'trapecio']);
// Fórmula Cuadrática
Route::get('/cuadratica/{a}/{b}/{c}', [operacionescontroller::class, 'cuadratica']);
