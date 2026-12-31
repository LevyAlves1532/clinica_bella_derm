<?php

namespace Database\Seeders;

use App\Enums\StatusEnum;
use App\Models\Category;
use App\Models\Procedure;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProcedureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userId = User::query()->where('email', 'admin@belladerm.com.br')->value('id');

        if (! $userId) {
            return;
        }

        $procedures = config('data.treatments.items', []);

        foreach ($procedures as $procedureData) {
            $category = Category::firstOrCreate([
                'name' => $this->categoryName($procedureData['title']),
            ], [
                'short_description' => 'Procedimentos estéticos faciais e corporais.',
                'status' => StatusEnum::PUBLISHED,
                'created_by' => $userId,
            ]);

            Procedure::updateOrCreate([
                'name' => $procedureData['title'],
            ], [
                'category_id' => $category->id,
                'icon' => $this->iconFor($procedureData['icon']),
                'short_description' => $procedureData['description'],
                'status' => StatusEnum::PUBLISHED,
                'is_emphasis' => $procedureData['featured'] ?? isset($procedureData['badge']),
                'created_by' => $userId,
            ]);
        }
    }

    private function categoryName(string $title): string
    {
        return match ($title) {
            'Melasma e Acne', 'Limpeza de Pele Profunda', 'Peelings Químicos' => 'Tratamentos Faciais',
            'Depilação a Laser', 'Criolipólise e Corporais' => 'Tratamentos Corporais',
            'Sobrancelhas e Micro' => 'Sobrancelhas e Micropigmentação',
            default => 'Avaliações e Harmonização',
        };
    }

    private function iconFor(string $icon): string
    {
        return match ($icon) {
            'face_3' => 'lucide-smile',
            'auto_fix_high' => 'lucide-wand-sparkles',
            'spa' => 'lucide-flower-2',
            'water_drop' => 'lucide-droplets',
            'sunny' => 'lucide-sun',
            'accessibility_new' => 'lucide-accessibility',
            'visibility' => 'lucide-eye',
            'clinical_notes' => 'lucide-notebook-tabs',
            default => 'lucide-sparkles',
        };
    }
}
