<?php

namespace App\Filament\Resources\World\Countries\Pages;

use App\Filament\Resources\World\Countries\CountryResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCountry extends ViewRecord
{
    protected static string $resource = CountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->icon('heroicon-m-pencil-square'),
        ];
    }
}
