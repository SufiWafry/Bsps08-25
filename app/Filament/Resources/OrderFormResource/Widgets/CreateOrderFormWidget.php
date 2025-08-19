<?php

namespace App\Filament\Resources\OrderFormResource\Widgets;

use Filament\Widgets\Widget;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use App\Models\OrderForm;
use App\Models\Recipient;
use App\Models\MilkBank;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Illuminate\Http\Request;
use IbrahimBougaoua\FilaProgress\Tables\Columns\ProgressBar;
use IbrahimBougaoua\FilaProgress\Tables\Columns\CircleProgress;

class CreateOrderFormWidget extends Widget implements HasForms, HasTable
{
    use InteractsWithForms;
    use InteractsWithTable;

    protected static string $view = 'filament.forms.create-order-form';
    protected int | string | array $columnSpan = 'full';

    public ?array $data = [];
    public ?int $recipient_id = null;
    public ?int $days_of_life = null;
    public ?int $gestation_age = null;
    public ?float $volume_needed_per_day = null;
    public ?float $weight = null;
    public ?float $feeding_volume_per_day = null;
    public ?float $safety_volume = null;
    public ?string $date_of_use = null;
    public ?int $milkbank_id = null;

    public function mount(Request $request): void
    {
        $this->recipient_id = $request->query('recipient_id');

        if ($this->recipient_id) {
            $this->form->fill([
                'recipient_id' => $this->recipient_id,
            ]);
        }
    }

    public $recipientId;

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('recipient_id')
                ->label('Recipient')
                ->options(Recipient::all()->pluck('name', 'id'))
                ->default($this->recipient_id)
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state) {
                    $this->recipient_id = $state;
                }),

            Forms\Components\Select::make('milkbank_id')
                ->label('Milkbank')
                ->options(function () {
                    $milkBanks = MilkBank::with('donor')->get();

                    $filteredMilkBanks = $milkBanks->filter(function ($milkBank) {
                        if (is_null($milkBank->donor)) {
                            return false;
                        }

                        $donorCount = OrderForm::where('recipient_id', $this->recipient_id)
                            ->whereHas('milkbank.donor', function ($query) use ($milkBank) {
                                $query->where('id', $milkBank->donor->id);
                            })
                            ->count();

                        return $donorCount < 3;
                    });

                    return $filteredMilkBanks->mapWithKeys(function ($item) {
                        $donorName = $item->donor ? $item->donor->name : 'Unknown Donor';
                        return [$item->id => "{$item->milk_number} ({$donorName})"];
                    });
                })
                ->searchable()
                ->required()
                ->reactive()
                ->afterStateUpdated(function ($state) {
                    $this->milkbank_id = $state;
                }),

            Forms\Components\TextInput::make('days_of_life')
                ->label('Days of Life')
                ->required()
                ->numeric()
                ->minValue(0),

            Forms\Components\TextInput::make('gestation_age')
                ->label('Gestation Age')
                ->required()
                ->numeric()
                ->minValue(0),

            Forms\Components\TextInput::make('volume_needed_per_day')
                ->label('Volume Needed per Day')
                ->required()
                ->numeric()
                ->minValue(0)
                ->suffix('ml'),

            Forms\Components\TextInput::make('weight')
                ->label('Weight')
                ->required()
                ->numeric()
                ->minValue(0)
                ->suffix('kg'),

            Forms\Components\TextInput::make('feeding_volume_per_day')
                ->label('Feeding Volume per Day')
                ->numeric()
                ->minValue(0)
                ->suffix('ml'),
                
               /* ->afterStateUpdated(function ($state, callable $set) {
                    $weight = $state['weight'] ?? 0;
                    $volumeNeededPerDay = $state['volume_needed_per_day'] ?? 0;
                    $set('feeding_volume_per_day', $weight * $volumeNeededPerDay); 
                }), */

            Forms\Components\TextInput::make('safety_volume')
                ->label('Satiety Volume')
                ->numeric()
                ->minValue(0)
                ->suffix('ml'),
                
                /*->afterStateUpdated(function ($state, callable $set) {
                    $weight = $state['weight'] ?? 0;
                    $volumeNeededPerDay = $state['volume_needed_per_day'] ?? 0;
                    $set('safety_volume', ($weight * $volumeNeededPerDay) / 8); 
                }), */

            Forms\Components\DatePicker::make('date_of_use')
                ->label('Date of Use')
                ->required()
                ->minDate(now()),
        ]);
    }

    public function table(Table $table): Table
{
    return $table
        ->query(fn () => OrderForm::query()
            ->when($this->recipient_id, fn ($query) => $query->where('recipient_id', $this->recipient_id)))
        ->columns([
            Tables\Columns\TextColumn::make('recipient.name')->label('Recipient Name')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('days_of_life')->label('Days of Life')
                ->sortable()
                ->searchable(),
            Tables\Columns\TextColumn::make('gestation_age')->label('Gestation Age'),
            Tables\Columns\TextColumn::make('volume_needed_per_day')->label('Volume Needed per Day (ml)'),
            Tables\Columns\TextColumn::make('weight')->label('Weight (kg)'),
            Tables\Columns\TextColumn::make('safety_volume')->label('Satiety Volume'),
            Tables\Columns\TextColumn::make('date_of_use')->label('Date of Use'),
            Tables\Columns\TextColumn::make('milkbank.id')->label('Milkbank ID'),
            Tables\Columns\TextColumn::make('milkbank.donor.name')->label('Donor Name'),

            CircleProgress::make('status')
                ->label('Status')
                ->getStateUsing(function ($record) {
                    if (!isset($record->milkbank) || !isset($record->milkbank->donor)) {
                        return [
                            'total' => 3,
                            'progress' => 0,
                            'color' => 'green',
                        ];
                    }

                    $donorCount = OrderForm::where('recipient_id', $record->recipient_id)
                        ->whereHas('milkbank.donor', function ($query) use ($record) {
                            $query->where('id', $record->milkbank->donor->id);
                        })
                        ->count();

                    return [
                        'total' => 3,
                        'progress' => $donorCount,
                        'color' => $donorCount === 3 ? 'red' : 'green',
                    ];
                })
                ->hideProgressValue(),
        ])
        ->defaultSort('id')
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
}




    public function create(): void
    {
        $donorCount = OrderForm::where('recipient_id', $this->recipient_id)
            ->whereHas('milkbank.donor', function ($query) {
                $query->where('id', $this->milkbank_id);
            })
            ->count();

        if ($donorCount >= 3) {
            session()->flash('error', 'This donor has already been chosen 3 times by the recipient.');
            return;
        }

        OrderForm::create($this->form->getState());
        $this->form->fill();
        $this->dispatch('order-created');
    }
}
