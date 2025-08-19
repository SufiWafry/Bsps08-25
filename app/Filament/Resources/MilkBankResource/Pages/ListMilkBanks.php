<?php

namespace App\Filament\Resources\MilkBankResource\Pages;

use App\Filament\Resources\MilkBankResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMilkBanks extends ListRecords
{
    protected static string $resource = MilkBankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
