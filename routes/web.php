<?php

use App\Filament\Admin\Pages\Content\AboutPage;
use App\Filament\Admin\Pages\Content\HeroPage;
use App\Models\Data;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $banner = Data::where('key', HeroPage::$KEY)->first();
    $about = Data::where('key', AboutPage::$KEY)->first();

    $data = [];

    $data['banner'] = $banner
        ? $banner->body
        : config('data.banner');

    $data['about'] = $about
        ? $about->body
        : config('data.about');

    return view('home', $data);
});

// Route::get('/', function () {
//     return view('welcome');
// });
