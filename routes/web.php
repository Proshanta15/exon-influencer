<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\InfluencerController;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('influencers', InfluencerController::class);
});

Route::get('/', function () {
    return view('welcome');
});



