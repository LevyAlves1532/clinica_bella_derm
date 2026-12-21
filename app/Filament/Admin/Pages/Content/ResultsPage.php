<?php

namespace App\Filament\Admin\Pages\Content;

use App\Enums\RoleEnum;
use App\Models\Data;
use Filament\Forms\Components\FileUpload;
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

class ResultsPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.results-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Resultados';

    protected static ?string $title = 'Conteúdo dos Resultados';

    public static string $KEY = 'results';

    protected static ?int $navigationSort = 30;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.results'));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Cabeçalho da seção')
                    ->columnSpan(2)
                    ->components([
                        TextInput::make('subtitle')
                            ->label('Subtítulo:'),
                        TextInput::make('title')
                            ->label('Título:'),
                    ]),
                Repeater::make('items')
                    ->label('Resultados:')
                    ->columnSpan(2)
                    ->columns(2)
                    ->minItems(1)
                    ->maxItems(8)
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                    ->components([
                        TextInput::make('eyebrow')
                            ->label('Identificação do caso:')
                            ->columnSpan(2),
                        TextInput::make('title')
                            ->label('Título:'),
                        Textarea::make('description')
                            ->label('Descrição:'),
                        FileUpload::make('imageBefore')
                            ->label('Imagem antes:')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('results'),
                        FileUpload::make('imageAfter')
                            ->label('Imagem depois:')
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('results'),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $defaults = config('data.results');

        $state['items'] = collect($state['items'] ?? [])->take(8)->map(
            function (array $item): array {
                return [
                    'eyebrow' => $item['eyebrow'] ?? '',
                    'title' => $item['title'] ?? '',
                    'description' => $item['description'] ?? '',
                    'imageBefore' => $item['imageBefore'] ?? null,
                    'imageAfter' => $item['imageAfter'] ?? null,
                ];
            }
        )->values()->all();

        $state = array_replace_recursive($defaults, $state);

        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => $state,
        ]);

        Notification::make()
            ->title('Conteúdo dos resultados salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
