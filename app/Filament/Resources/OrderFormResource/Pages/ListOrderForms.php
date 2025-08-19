<?php

namespace App\Filament\Resources\OrderFormResource\Pages;

use App\Filament\Resources\OrderFormResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Tables;
use App\Filament\Resources\OrderFormResource\Widgets\CreateOrderFormWidget;
use App\Models\OrderForm;
use Livewire\Attributes\On;

class ListOrderForms extends ListRecords
{
    protected static string $resource = OrderFormResource::class;

    #[On('order-created')] 
    public function refresh() {}

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
    protected function getHeaderWidgets(): array 
    {
        return [
            CreateOrderFormWidget::class,
        ];
    } 
}