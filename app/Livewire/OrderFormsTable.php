<?php

namespace App\Http\Livewire;

use App\Models\OrderForm;
use Livewire\Component;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Contracts\HasTable;
use Filament\Forms\Concerns\InteractsWithTable;


class OrderFormsTable extends Component implements HasTable
{
    use InteractsWithTable;
    
    public $recipientId;

    protected $listeners = ['recipientSelected' => 'setRecipient'];

    public function setRecipient($recipientId)
    {
        $this->recipientId = $recipientId;
    }

    protected function getTableQuery(): Builder
    {
        return OrderForm::where('recipient_id', $this->recipientId);
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('id')->label('Order ID'),
            TextColumn::make('recipient.name')->label('Recipient Name'),
            TextColumn::make('days_of_life')->label('Days of Life'),
            TextColumn::make('gestation_age')->label('Gestation Age'),
            TextColumn::make('volume_needed_per_day')->label('Volume Needed per Day'),
            TextColumn::make('weight')->label('Weight'),
            TextColumn::make('feeding_volume_per_day')->label('Feeding Volume per Day'),
            TextColumn::make('safety_volume')->label('Safety Volume'),
            TextColumn::make('date_of_use')->label('Date of Use')->date(),
        ];
    }

    public function render()
    {
        return view('livewire.order-forms-table');
    }
}
