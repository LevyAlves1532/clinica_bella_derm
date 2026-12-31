<?php

namespace App\Filament\Admin\Resources\Procedures\Pages;

use App\Filament\Admin\Resources\Procedures\ProcedureResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewProcedure extends ViewRecord
{
    protected static string $resource = ProcedureResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
