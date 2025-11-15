<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
use App\Http\Controllers\TinTucController;
Route::get('/', [TinTucController::class, 'index'])->name('tin.index');
Route::get('/tin/{id}', [TinTucController::class, 'show'])->name('tin.show');
Route::get('/danhmuc/{id}', [TinTucController::class, 'theoDanhMuc'])->name('tin.danhmuc');

use App\Http\Controllers\Admin\TinTucAdminController;

Route::prefix('admin')->group(function () {
    Route::get('tintuc', [TinTucAdminController::class, 'index'])->name('admin.tintuc.index');
    Route::get('tintuc/create', [TinTucAdminController::class, 'create'])->name('admin.tintuc.create');
    Route::get('tintuc/{id}/edit', [TinTucAdminController::class, 'edit'])->name('admin.tintuc.edit');
});
