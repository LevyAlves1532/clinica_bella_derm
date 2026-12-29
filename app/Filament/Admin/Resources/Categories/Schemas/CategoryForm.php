<?php

namespace App\Filament\Admin\Resources\Categories\Schemas;

use App\Enums\RoleEnum;
use App\Enums\StatusEnum;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                    ->maxLength(500)
                    ->rows(4)
                    ->columnSpan(2),
                Hidden::make('created_by')
                    ->default(fn (): ?int => Auth::id())
                    ->required(),
            ]);
    }
}
