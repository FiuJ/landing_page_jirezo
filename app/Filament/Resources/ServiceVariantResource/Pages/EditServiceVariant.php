<?php

namespace App\Filament\Resources\ServiceVariantResource\Pages;

use App\Filament\Resources\ServiceVariantResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditServiceVariant extends EditRecord
{
    protected static string $resource = ServiceVariantResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
