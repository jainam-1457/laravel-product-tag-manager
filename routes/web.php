<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RuleController;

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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Product Management Resource Route
Route::resource('products', ProductController::class);

// Rule Management Resource Route
Route::resource('rules', RuleController::class);
// Apply Rule Route
Route::post('rules/{rule}/apply', [RuleController::class, 'applyRule'])->name('rules.apply');
