<?php

namespace App\Filament\Resources\Residentials\Pages;

use App\Filament\Resources\Residentials\ResidentialResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResidentials extends ListRecords
{
    protected static string $resource = ResidentialResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
