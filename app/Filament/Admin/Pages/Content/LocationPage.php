<?php

namespace App\Filament\Admin\Pages\Content;

use App\Enums\RoleEnum;
use App\Models\Data;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class LocationPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.location-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Localização';

    protected static ?string $title = 'Conteúdo da Localização';

    public static string $KEY = 'location';

    protected static ?int $navigationSort = 60;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.location'));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Links do mapa')
                    ->columnSpan(2)
                    ->components([
                        TextInput::make('map_embed')
                            ->label('Link embed do Google Maps:')
                            ->url()
                            ->helperText('Quando preenchido, o mapa embed terá prioridade sobre o link alternativo.'),
                        TextInput::make('map_link')
                            ->label('Link alternativo do mapa:')
                            ->url()
                            ->helperText('Usado para abrir um serviço de mapas quando o embed não estiver preenchido.'),
                    ]),
                Repeater::make('details')
                    ->label('Detalhes da localização:')
                    ->columnSpan(2)
                    ->columns(2)
                    ->minItems(3)
                    ->maxItems(3)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                    ->components([
                        TextInput::make('title')
                            ->label('Título:'),
                        TextInput::make('details.0')
                            ->label('Informação principal:'),
                        TextInput::make('details.1')
                            ->label('Informação complementar:'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $defaults = config('data.location');

        $state['details'] = collect($state['details'] ?? [])->take(3)->values()->map(
            function (array $detail, int $index) use ($defaults): array {
                return [
                    'icon' => $defaults['details'][$index]['icon'],
                    'title' => $detail['title'] ?? $defaults['details'][$index]['title'],
                    'details' => array_values(array_filter($detail['details'] ?? [])),
                ];
            }
        )->all();

        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => array_replace_recursive($defaults, $state),
        ]);

        Notification::make()
            ->title('Conteúdo da localização salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
