<?php

namespace App\Filament\Admin\Pages\Content;

use App\Enums\RoleEnum;
use App\Models\Data;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class BenefitsPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.benefits-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Beneficios';

    protected static ?string $title = 'Conteúdo dos Beneficios';

    public static string $KEY = 'benefits';

    protected static ?int $navigationSort = 20;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.benefits'));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Cabeçalho da seção')
                    ->columnSpan(2)
                    ->columns(2)
                    ->components([
                        TextInput::make('subtitle')
                            ->label('Subtítulo:'),
                        TextInput::make('title')
                            ->label('Título:'),
                    ]),
                Repeater::make('items')
                    ->label('Benefícios:')
                    ->columnSpan(2)
                    ->columns(2)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->components([
                        TextInput::make('title')
                            ->label('Título:')
                            ->columnSpan(2),
                        Textarea::make('description')
                            ->label('Descrição:')
                            ->columnSpan(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $defaults = config('data.benefits');

        $state['items'] = collect($state['items'] ?? [])->values()->map(
            function (array $item, int $index) use ($defaults): array {
                return [
                    'icon' => $defaults['items'][$index]['icon'],
                    'title' => $item['title'] ?? $defaults['items'][$index]['title'],
                    'description' => $item['description'] ?? $defaults['items'][$index]['description'],
                ];
            }
        )->all();

        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => $state,
        ]);

        Notification::make()
            ->title('Conteúdo dos benefícios salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
