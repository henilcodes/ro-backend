<?php

namespace App\Filament\Resources\World\Countries\Pages;

use App\Filament\Resources\World\Countries\CountryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCountry extends CreateRecord
{
    protected static string $resource = CountryResource::class;
}
