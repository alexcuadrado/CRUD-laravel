<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MovimientoController;
use App\Http\Controllers\ProyectoController;
use GuzzleHttp\Middleware;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::redirect('/', 'login');

Route::group(['middleware' => ['guest']], function(){
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::get('connect', [AuthController::class, 'connect'])->name('connect');
});

Route::group(['middleware' => ['MsGraphAuthenticated']], function(){
    Route::get('/proyectos', [ProyectoController::class, 'index'])->name('proyectos.index');
    Route::get('/proyectos/crear', [ProyectoController::class, 'create'])->name('proyectos.create');
    Route::post('/proyectos', [ProyectoController::class, 'store'])->name('proyectos.store');
    Route::get('/proyectos/{proyecto}/editar', [ProyectoController::class, 'edit'])->name('proyectos.edit');
    Route::put('/proyectos/{proyecto}', [ProyectoController::class, 'update'])->name('proyectos.update');
    Route::delete('/proyectos/{proyecto}/', [ProyectoController::class, 'destroy'])->name('proyectos.destroy');
    Route::get('logout', [AuthController::class, 'logout'])->name('logout');
});

//Route for show of MovimientoController with MsGraphAuthenticated middleware
Route::group(['middleware' => ['MsGraphAuthenticated']], function(){
    // Route::get('/movimientos/{proyecto}', [MovimientoController::class, 'show'])->name('movimientos.show');
    // get for route /movimientos/{proyecto} call MovimientoController@show with parameter id
    Route::get('/movimientos/{proyecto}', [MovimientoController::class, 'show'])->name('movimientos.show');
});

// on route /proyectos/lista return  view lista-proyectos-doctor.blade.php
Route::get('/proyectos/lista', function () {
    return view('lista-proyectos-doctor');
});