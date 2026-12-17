<?php

namespace App\Filament\Admin\Resources\Users\Schemas;

use App\Enums\RoleEnum;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label('Nome')
                    ->icon('heroicon-o-user'),
                TextEntry::make('email')
                    ->label('E-mail')
                    ->icon('heroicon-o-envelope')
                    ->copyable()
                    ->copyMessage('E-mail copiado'),
                TextEntry::make('role')
                    ->label('Cargo')
                    ->badge()
                    ->formatStateUsing(fn (RoleEnum $state): string => $state->label())
                    ->icon('heroicon-o-shield-check'),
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
