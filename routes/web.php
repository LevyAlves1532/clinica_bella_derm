<?php

use App\Filament\Admin\Pages\Content\AboutPage;
use App\Filament\Admin\Pages\Content\BenefitsPage;
use App\Filament\Admin\Pages\Content\HeroPage;
use App\Filament\Admin\Pages\Content\ResultsPage;
use App\Filament\Admin\Pages\Content\TestimonialsPage;
use App\Models\Data;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $banner = Data::where('key', HeroPage::$KEY)->first();
    $about = Data::where('key', AboutPage::$KEY)->first();
    $benefits = Data::where('key', BenefitsPage::$KEY)->first();
    $results = Data::where('key', ResultsPage::$KEY)->first();
    $testimonials = Data::where('key', TestimonialsPage::$KEY)->first();

    $data = [];

    $data['banner'] = $banner
        ? $banner->body
        : config('data.banner');

    $data['about'] = $about
        ? $about->body
        : config('data.about');

    $data['benefits'] = $benefits
        ? $benefits->body
        : config('data.benefits');

    $data['results'] = $results
        ? $results->body
        : config('data.results');

    $data['testimonials'] = $testimonials
        ? $testimonials->body
        : config('data.testimonials');

    return view('home', $data);
});

// Route::get('/', function () {
//     return view('welcome');
// });
