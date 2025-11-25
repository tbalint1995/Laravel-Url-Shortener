<?php

use App\Http\Controllers\RedirectController;
use App\Models\Redirect;
use Illuminate\Support\Facades\Route;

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
    $list = Redirect::orderby('id', 'desc')->get();
    return view('list', compact("list"));
})->name('list');

Route::get('/new', function () {
    return view('new');
})->name('new');

Route::post('/new', [RedirectController::class, 'store'])->name('post.new');

Route::get('/r/{redirect:redirect_code}', [RedirectController::class, 'go'])->name('go');