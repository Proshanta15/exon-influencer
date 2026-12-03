<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\InfluencerController;
use App\Models\Influencer;


Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('influencers', InfluencerController::class);
});

Route::get('/', function () {
    return view('welcome');
});

Route::get('/influencer', function(){
    $influencers = Influencer::with([
        'comments',
        'products'
    ])->latest()->get();
    return view('influencer', compact('influencers'));
});


