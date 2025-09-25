<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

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

    return Inertia::render('Home',[
        'username' => 'chawkiiii',
        'password' => 'Karbachi'
    ]);
    //return view('welcome');
})->name('home');


Route::get('/contact', function () {

    return Inertia::render('Contact',[
        'username' => 'chawkiiii',
        'password' => 'Karbachi'
    ]);
    //return view('welcome');
}) ->name('contact');

Route::get('/auth/register', function () {

    return Inertia::render('Auth/CustomRegister');
    //return view('welcome');
}) ->name('auth.register');


Route::post('/auth/register', [AuthController::class, 'CustomRegister']) ->name('auth.register');
