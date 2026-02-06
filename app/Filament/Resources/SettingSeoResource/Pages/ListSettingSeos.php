<?php

namespace App\Filament\Resources\SettingSeoResource\Pages;

use App\Filament\Resources\SettingSeoResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettingSeos extends ListRecords
{
    protected static string $resource = SettingSeoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
