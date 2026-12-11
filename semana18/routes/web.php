<?php

use App\Http\Controllers\ProdutoController;

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you register web routes for your application. These routes
| are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now go create something great!
*/

Route::resource('produtos', ProdutoController::class)->except(['show', 'destroy']);
Route::get('/', function () {
    return view('welcome');
});
