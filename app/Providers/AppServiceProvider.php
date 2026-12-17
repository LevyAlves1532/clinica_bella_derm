<?php

namespace App\Providers;

use App\Models\Data;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer('containers.banner', function (View $view): void {
            $banner = array_replace_recursive(
                config('data.banner', []),
                Data::query()->where('key', 'hero')->value('body') ?? [],
            );

            foreach (['first', 'second'] as $buttonKey) {
                if (is_string($banner['buttons'][$buttonKey] ?? null)) {
                    $banner['button'][$buttonKey]['label'] = $banner['buttons'][$buttonKey];
                }
            }

            if (filled($banner['image'] ?? null) && ! str_starts_with($banner['image'], 'http')) {
                $banner['image'] = asset('storage/'.ltrim($banner['image'], '/'));
            }

            $view->with('banner', $banner);
        });
    }
}
