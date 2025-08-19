<?php

namespace App\Filament\Resources\MilkBankResource\Pages;

use App\Filament\Resources\MilkBankResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMilkBank extends EditRecord
{
    protected static string $resource = MilkBankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
