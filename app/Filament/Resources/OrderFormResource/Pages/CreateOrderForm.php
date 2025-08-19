<?php

namespace App\Filament\Resources\OrderFormResource\Pages;

use App\Filament\Resources\OrderFormResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrderForm extends CreateRecord
{
    protected static string $resource = OrderFormResource::class;

    // This ensures the recipient_id is passed into the view
    protected function getViewData(): array
    {
        return array_merge(parent::getViewData(), [
            'recipient_id' => request()->get('recipient_id'),
        ]);
    }
}

