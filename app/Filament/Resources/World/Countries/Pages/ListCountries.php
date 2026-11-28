<?php

namespace App\Filament\Resources\World\Countries\Pages;

use App\Filament\Resources\World\Countries\CountryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCountries extends ListRecords
{
    protected static string $resource = CountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // CreateAction::make()->icon('heroicon-m-plus-circle'),
        ];
    }
}
