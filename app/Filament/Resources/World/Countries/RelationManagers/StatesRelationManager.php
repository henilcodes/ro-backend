<?php

namespace App\Filament\Resources\World\Countries\RelationManagers;

use App\Filament\Resources\World\States\StateResource;
use Filament\Resources\RelationManagers\RelationManager;

class StatesRelationManager extends RelationManager
{
    protected static string $relationship = 'states';
    protected static ?string $relatedResource = StateResource::class;
    
}
