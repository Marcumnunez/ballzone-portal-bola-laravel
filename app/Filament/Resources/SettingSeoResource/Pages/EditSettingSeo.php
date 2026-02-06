<?php

namespace App\Filament\Resources\SettingSeoResource\Pages;

use App\Filament\Resources\SettingSeoResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSettingSeo extends EditRecord
{
    protected static string $resource = SettingSeoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
