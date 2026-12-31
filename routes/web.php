<?php

use App\Filament\Admin\Pages\Content\AboutPage;
use App\Filament\Admin\Pages\Content\BenefitsPage;
use App\Filament\Admin\Pages\Content\CtaPage;
use App\Filament\Admin\Pages\Content\FaqPage;
use App\Filament\Admin\Pages\Content\HeroPage;
use App\Filament\Admin\Pages\Content\LocationPage;
use App\Filament\Admin\Pages\Content\ResultsPage;
use App\Filament\Admin\Pages\Content\TestimonialsPage;
use App\Models\Data;
use App\Models\Procedure;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $banner = Data::where('key', HeroPage::$KEY)->first();
    $about = Data::where('key', AboutPage::$KEY)->first();
    $benefits = Data::where('key', BenefitsPage::$KEY)->first();
    $results = Data::where('key', ResultsPage::$KEY)->first();
    $testimonials = Data::where('key', TestimonialsPage::$KEY)->first();
    $faq = Data::where('key', FaqPage::$KEY)->first();
    $location = Data::where('key', LocationPage::$KEY)->first();
    $cta = Data::where('key', CtaPage::$KEY)->first();
    $procedures = Procedure::query()
        ->with('category')
        ->where('status', 0)
        ->orderByDesc('is_emphasis')
        ->orderBy('name')
        ->get();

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

    $data['faq'] = $faq
        ? $faq->body
        : config('data.faq');

    $data['location'] = $location
        ? $location->body
        : config('data.location');

    $data['cta'] = $cta
        ? $cta->body
        : config('data.cta');

    $data['procedures'] = $procedures;

    return view('home', $data);
});

// Route::get('/', function () {
//     return view('welcome');
// });
