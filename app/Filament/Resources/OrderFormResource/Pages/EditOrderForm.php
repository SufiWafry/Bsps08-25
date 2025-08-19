<?php

namespace App\Filament\Resources\OrderFormResource\Pages;

use App\Filament\Resources\OrderFormResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrderForm extends EditRecord
{
    protected static string $resource = OrderFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
