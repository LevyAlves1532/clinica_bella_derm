<?php

namespace App\Filament\Admin\Resources\Procedures\Schemas;

use App\Enums\RoleEnum;
use App\Enums\StatusEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Guava\IconPicker\Forms\Components\IconPicker;
use Illuminate\Support\Facades\Auth;

class ProcedureForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Categoria')
                    ->relationship('category', 'name')
                    ->searchable()
                    ->preload()
                    ->native(false),
                IconPicker::make('icon')
                    ->label('Ícone')
                    ->sets([
                        'heroicons',
                        'lucide',
                        'icon-picker-icons',
                    ])
                    ->required(),
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255)
                    ->columnSpan(fn () => !Auth::user()->minRoleRequired(RoleEnum::AUTHOR) ? 2 : 1)
                    ->autofocus(),
                Select::make('status')
                    ->label('Status')
                    ->options(collect(StatusEnum::cases())->mapWithKeys(
                        fn (StatusEnum $status): array => [$status->value => $status->label()]
                    )->all())
                    ->default(StatusEnum::SKETCH->value)
                    ->required()
                    ->native(false)
                    ->hidden(fn () => !Auth::user()->minRoleRequired(RoleEnum::AUTHOR)),
                Textarea::make('short_description')
                    ->label('Descrição curta')
                    ->required()
                    ->maxLength(500)
                    ->rows(4)
                    ->columnSpan(2),
                Toggle::make('is_emphasis')
                    ->label('Destacar procedimento')
                    ->default(false),
                Hidden::make('created_by')
                    ->default(fn (): ?int => Auth::id()),
            ]);
    }
}
