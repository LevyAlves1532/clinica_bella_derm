<?php

namespace App\Filament\Admin\Resources\Categories\Schemas;

use App\Enums\StatusEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nome')
                    ->icon('heroicon-o-tag'),
                TextEntry::make('short_description')
                    ->label('Descrição curta')
                    ->icon('heroicon-o-document-text')
                    ->placeholder('Sem descrição cadastrada'),
                TextEntry::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (StatusEnum $state): string => $state->label())
                    ->icon('heroicon-o-check-circle'),
                TextEntry::make('createdBy.name')
                    ->label('Criado por')
                    ->icon('heroicon-o-user'),
                TextEntry::make('created_at')
                    ->label('Cadastrado em')
                    ->dateTime('d/m/Y H:i')
                    ->icon('heroicon-o-calendar-days'),
                TextEntry::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->icon('heroicon-o-clock'),
            ]);
    }
}
