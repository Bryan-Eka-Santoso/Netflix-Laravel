<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Films;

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

Route::redirect('/', '/english');

Route::get('/english', function () {
    return view('home-en');
});

Route::get('/indonesia', function () {
    return view('home-id');
});

// Route::get('/reviews', function () {
//     return view('reviews');
// });

Route::get('/films', [Films::class, 'index'])->name('films');
Route::get('/films/movies', [Films::class, 'movies'])->name('films.movies');
Route::get('/films/series', [Films::class, 'series'])->name('films.series');

Route::get('/films/{genre}', [Films::class, 'indexByGenre'])->name('films.genre');
Route::get('/films/movies/{genre}', [Films::class, 'moviesByGenre'])->name('films.movies.genre');
Route::get('/films/series/{genre}', [Films::class, 'seriesByGenre'])->name('films.series.genre');

Route::get('/reviews', [Films::class, 'reviews'])->name('reviews');
Route::get('/reviews/{req}', [Films::class, 'reviewsByReq'])->name('reviews.req');
