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

class FaqPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.faq-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Perguntas Frequentes';

    protected static ?string $title = 'Conteúdo das Perguntas Frequentes';

    public static string $KEY = 'faq';

    protected static ?int $navigationSort = 50;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.faq'));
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
                    ->label('Perguntas frequentes:')
                    ->columnSpan(2)
                    ->columns(2)
                    ->minItems(1)
                    ->maxItems(10)
                    ->itemLabel(fn (array $state): ?string => $state['question'] ?? null)
                    ->components([
                        TextInput::make('question')
                            ->label('Pergunta:')
                            ->columnSpan(2),
                        Textarea::make('answer')
                            ->label('Resposta:')
                            ->columnSpan(2),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        $state = $this->form->getState();
        $defaults = config('data.faq');

        $state['items'] = collect($state['items'] ?? [])->take(10)->values()->map(
            fn (array $item): array => [
                'question' => $item['question'] ?? '',
                'answer' => $item['answer'] ?? '',
            ],
        )->all();

        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => array_replace_recursive($defaults, $state),
        ]);

        Notification::make()
            ->title('Conteúdo das perguntas frequentes salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
