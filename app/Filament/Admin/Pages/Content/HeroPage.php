<?php

namespace App\Filament\Admin\Pages\Content;

use App\Enums\RoleEnum;
use App\Models\Data;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Concerns\RestrictsFileUploadsToSchemaComponents;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use UnitEnum;

class HeroPage extends Page implements HasSchemas
{
    use InteractsWithSchemas, RestrictsFileUploadsToSchemaComponents;

    protected string $view = 'filament.admin.pages.content.hero-page';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdo';

    protected static ?string $navigationLabel = 'Banner';

    protected static ?string $title = 'Conteúdo do Banner';

    public static string $KEY = 'hero';

    public ?array $data = [];

    public function mount(): void
    {
        $data = Data::where(['key' => self::$KEY])->first();
        $content = $data?->toArray();
        $this->form->fill(is_array($content) ? $content['body'] : []);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Grid::make(2)
                    ->columnSpan(2)
                    ->components([
                        Section::make()
                            ->components([
                                TextInput::make('tag')
                                    ->label('Tag:'),
                                TextInput::make('title')
                                    ->label('Título:'),
                                Textarea::make('text')
                                    ->label('Texto:'),
                                Section::make()
                                    ->columns(2)
                                    ->components([
                                        TextInput::make('buttons.first.label')
                                            ->label('Rótulo do Botão Principal:'),
                                        TextInput::make('buttons.second.label')
                                            ->label('Rótulo do Botão Secundário:'),
                                    ]),
                            ]),

                        FileUpload::make('image')
                            ->label('Imagem:')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatioOptions([
                                '1:1',
                            ])
                            ->imageAspectRatio('1:1')
                            ->automaticallyOpenImageEditorForAspectRatio()
                            ->acceptedFileTypes(['image/png', 'image/jpg', 'image/jpeg'])
                            ->disk('public')
                            ->visibility('public')
                            ->directory('hero'),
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
