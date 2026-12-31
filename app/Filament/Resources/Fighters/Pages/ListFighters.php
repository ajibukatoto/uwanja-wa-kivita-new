<?php

namespace App\Filament\Resources\Fighters\Pages;

use App\Filament\Resources\Fighters\FighterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFighters extends ListRecords
{
    protected static string $resource = FighterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
