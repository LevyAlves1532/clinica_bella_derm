<?php

namespace App\Filament\Admin\Pages\Content;

use App\Enums\RoleEnum;
use App\Models\Data;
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

class CtaPage extends Page implements HasSchemas
{
    use InteractsWithSchemas;

    protected string $view = 'filament.admin.pages.content.cta-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Ação';

    protected static ?string $title = 'Conteúdo da Ação';

    public static string $KEY = 'cta';

    protected static ?int $navigationSort = 70;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();

        $this->form->fill($data?->body ?? config('data.cta'));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Conteúdo da chamada para ação')
                    ->columnSpan(2)
                    ->components([
                        TextInput::make('title')
                            ->label('Título:'),
                        Textarea::make('description')
                            ->label('Descrição:'),
                        TextInput::make('button.label')
                            ->label('Rótulo do botão:'),
                        TextInput::make('button.href')
                            ->label('Link do botão:')
                            ->url(),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => array_replace_recursive(
                config('data.cta'),
                $this->form->getState(),
            ),
        ]);

        Notification::make()
            ->title('Conteúdo da ação salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
