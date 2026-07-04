<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Pages live in resources/views/pages/ and are served with Route::view().
| Use a controller returning view('pages.name') when a page needs data.
|
*/

Route::view('/', 'pages.home')->name('home');
