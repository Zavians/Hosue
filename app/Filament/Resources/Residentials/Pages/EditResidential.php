<?php

namespace App\Filament\Resources\Residentials\Pages;

use App\Filament\Resources\Residentials\ResidentialResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditResidential extends EditRecord
{
    protected static string $resource = ResidentialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
