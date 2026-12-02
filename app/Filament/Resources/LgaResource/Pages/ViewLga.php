<?php

namespace App\Filament\Resources\LgaResource\Pages;

use App\Filament\Resources\LgaResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLga extends ViewRecord
{
    protected static string $resource = LgaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
        ];
    }
}
