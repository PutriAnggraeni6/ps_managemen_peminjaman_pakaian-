<?php

namespace App\Filament\Resources\PakaianResource\Pages;

use App\Filament\Resources\PakaianResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPakaian extends EditRecord
{
    protected static string $resource = PakaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
