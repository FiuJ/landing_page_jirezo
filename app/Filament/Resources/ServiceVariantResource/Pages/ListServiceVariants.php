<?php

namespace App\Filament\Resources\ServiceVariantResource\Pages;

use App\Filament\Resources\ServiceVariantResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListServiceVariants extends ListRecords
{
    protected static string $resource = ServiceVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
