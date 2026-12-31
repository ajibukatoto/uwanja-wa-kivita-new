<?php

namespace App\Filament\Resources\Fighters\Pages;

use App\Filament\Resources\Fighters\FighterResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditFighter extends EditRecord
{
    protected static string $resource = FighterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
