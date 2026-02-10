<?php

namespace App\Filament\Resources\PakaianResource\Pages;

use App\Filament\Resources\PakaianResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPakaians extends ListRecords
{
    protected static string $resource = PakaianResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
