<?php

namespace App\Filament\Resources\Trails\Pages;

use App\Filament\Resources\Trails\TrailResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageTrails extends ManageRecords
{
    protected static string $resource = TrailResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
