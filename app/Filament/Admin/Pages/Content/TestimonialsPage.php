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

class TestimonialsPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.testimonials-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Depoimentos';

    protected static ?string $title = 'Conteúdo dos Depoimentos';

    public static string $KEY = 'testimonials';

    protected static ?int $navigationSort = 40;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.testimonials'));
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
                        Textarea::make('text')
                            ->label('Texto de apoio:')
                            ->columnSpan(2),
                    ]),
                Repeater::make('items')
                    ->label('Depoimentos:')
                    ->columnSpan(2)
                    ->columns(2)
                    ->minItems(3)
                    ->maxItems(3)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                    ->components([
                        TextInput::make('name')
                            ->label('Paciente:'),
                        TextInput::make('treatment')
                            ->label('Tratamento:'),
                        Textarea::make('quote')
                            ->label('Depoimento:')
                            ->columnSpan(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $defaults = config('data.testimonials');

        $state['items'] = collect($state['items'] ?? [])->take(3)->values()->map(
            function (array $item, int $index) use ($defaults): array {
                return [
                    'quote' => $item['quote'] ?? $defaults['items'][$index]['quote'],
                    'name' => $item['name'] ?? $defaults['items'][$index]['name'],
                    'treatment' => $item['treatment'] ?? $defaults['items'][$index]['treatment'],
                ];
            }
        )->all();

        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => array_replace_recursive($defaults, $state),
        ]);

        Notification::make()
            ->title('Conteúdo dos depoimentos salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
