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
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class AboutPage extends Page implements HasSchemas
{
    use InteractsWithSchemas, RestrictsFileUploadsToSchemaComponents;

    protected string $view = 'filament.admin.pages.content.about-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Sobre';

    protected static ?string $title = 'Conteúdo do Sobre';

    public static string $KEY = 'about';

    protected static ?int $navigationSort = 10;

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::query()->where('key', self::$KEY)->first();
        $this->form->fill($data?->body ?? config('data.about'));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make()
                    ->columns(4)
                    ->columnSpan(2)
                    ->components([
                        TextInput::make('infos.first.label')
                            ->label('Informativo 01:'),
                        TextInput::make('infos.second.label')
                            ->label('Informativo 02:'),
                        TextInput::make('infos.third.label')
                            ->label('Informativo 03:'),
                        TextInput::make('infos.fourth.label')
                            ->label('Informativo 04:'),
                    ]),

                Section::make()
                    ->components([
                        FileUpload::make('images.first')
                            ->label('Imagem da Equipe:')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions([
                                '3:4',
                            ])
                            ->imageAspectRatio('3:4')
                            ->automaticallyOpenImageEditorForAspectRatio()
                            ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                            ->disk('public')
                            ->visibility('public')
                            ->directory('about'),

                        FileUpload::make('images.second')
                            ->label('Imagem do Atendimento:')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions([
                                '3:4',
                            ])
                            ->imageAspectRatio('3:4')
                            ->automaticallyOpenImageEditorForAspectRatio()
                            ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                            ->disk('public')
                            ->visibility('public')
                            ->directory('about'),
                    ]),

                Section::make()
                    ->components([
                        TextInput::make('subtitle')
                            ->label('Subtítulo:'),
                        TextInput::make('title')
                            ->label('Título:'),
                        Textarea::make('texts.first')
                            ->label('Texto 01:'),
                        Textarea::make('texts.second')
                            ->label('Texto 02:'),
                    ]),

                Repeater::make('doctors')
                    ->label('Doutores:')
                    ->columnSpan(2)
                    ->columns(3)
                    ->components([
                        TextInput::make('name')
                            ->label('Nome:'),
                        TextInput::make('role')
                            ->label('Cargo:'),
                        TextInput::make('registration')
                            ->label('Documento:'),
                        Textarea::make('description')
                            ->label('Descrição:')
                            ->columnSpan(3),
                    ]),
            ])
            ->statePath('data');
    }

    public function submit(): void
    {
        Data::updateOrCreate([
            'key' => self::$KEY,
        ], [
            'body' => $this->form->getState(),
        ]);

        Notification::make()
            ->title('Conteúdo da Seção salvo com sucesso')
            ->success()
            ->send();
    }

    public static function canAccess(): bool
    {
        return Auth::user()->minRoleRequired(RoleEnum::EDITOR);
    }
}
