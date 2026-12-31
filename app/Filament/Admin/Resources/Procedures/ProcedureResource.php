<?php

namespace App\Filament\Admin\Resources\Procedures;

use App\Filament\Admin\Resources\Procedures\Pages\CreateProcedure;
use App\Filament\Admin\Resources\Procedures\Pages\EditProcedure;
use App\Filament\Admin\Resources\Procedures\Pages\ListProcedures;
use App\Filament\Admin\Resources\Procedures\Pages\ViewProcedure;
use App\Filament\Admin\Resources\Procedures\Schemas\ProcedureForm;
use App\Filament\Admin\Resources\Procedures\Schemas\ProcedureInfolist;
use App\Filament\Admin\Resources\Procedures\Tables\ProceduresTable;
use App\Models\Procedure;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProcedureResource extends Resource
{
    protected static ?string $model = Procedure::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSparkles;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'Procedimento';

    protected static string|UnitEnum|null $navigationGroup = 'Procedimentos';

    public static function form(Schema $schema): Schema
    {
        return ProcedureForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return ProcedureInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProceduresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProcedures::route('/'),
            'create' => CreateProcedure::route('/create'),
            'view' => ViewProcedure::route('/{record}'),
            'edit' => EditProcedure::route('/{record}/edit'),
        ];
    }
}
