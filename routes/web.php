<?php

use App\Filament\Admin\Pages\Content\HeroPage;
use App\Models\Data;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $banner = Data::where('key', HeroPage::$KEY)->first();

    $data = [];

    $data['banner'] = $banner
        ? $banner->body
        : config('data.banner');

    return view('home', $data);
});

// Route::get('/', function () {
//     return view('welcome');
// });
