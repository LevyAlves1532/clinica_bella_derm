<?php

namespace Database\Seeders;

use App\Enums\RoleEnum;
use App\Filament\Admin\Pages\Content\AboutPage;
use App\Filament\Admin\Pages\Content\BenefitsPage;
use App\Filament\Admin\Pages\Content\CtaPage;
use App\Filament\Admin\Pages\Content\FaqPage;
use App\Filament\Admin\Pages\Content\HeroPage;
use App\Filament\Admin\Pages\Content\LocationPage;
use App\Filament\Admin\Pages\Content\ResultsPage;
use App\Filament\Admin\Pages\Content\TestimonialsPage;
use App\Models\Data;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::firstOrCreate([
            'email' => 'admin@belladerm.com.br',
        ], [
            'name' => 'Admin',
            'password' => 'Blldrm1231#',
            'role' => RoleEnum::ADMIN,
        ]);

        Data::firstOrCreate([
            'key' => HeroPage::$KEY,
        ], [
            'body' => config('data.banner'),
        ]);

        Data::firstOrCreate([
            'key' => AboutPage::$KEY,
        ], [
            'body' => config('data.about'),
        ]);

        Data::firstOrCreate([
            'key' => BenefitsPage::$KEY,
        ], [
            'body' => config('data.benefits'),
        ]);

        Data::firstOrCreate([
            'key' => ResultsPage::$KEY,
        ], [
            'body' => config('data.results'),
        ]);

        Data::firstOrCreate([
            'key' => TestimonialsPage::$KEY,
        ], [
            'body' => config('data.testimonials'),
        ]);

        Data::firstOrCreate([
            'key' => FaqPage::$KEY,
        ], [
            'body' => config('data.faq'),
        ]);

        Data::firstOrCreate([
            'key' => LocationPage::$KEY,
        ], [
            'body' => config('data.location'),
        ]);

        Data::firstOrCreate([
            'key' => CtaPage::$KEY,
        ], [
            'body' => config('data.cta'),
        ]);

        $this->call([
            ProcedureSeeder::class,
        ]);
    }
}
