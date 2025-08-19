<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderFormResource\Pages;
use App\Filament\Resources\OrderFormResource\Widgets\CreateOrderFormWidget;
use App\Models\OrderForm;
use App\Models\Recipient;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Widgets\Widget;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BooleanColumn;
use Filament\Tables\Columns\BadgeColumn;
use Livewire\Component as Livewire;

class OrderFormResource extends Resource
{
    protected static ?string $model = OrderForm::class;
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('recipient_id')
                ->label('Recipient')
                ->options(Recipient::all()->pluck('name', 'id'))
                ->searchable()
                ->required()
                ->default(fn (?OrderForm $record) => request()->get('recipient_id'))
                ->disabled(fn (?OrderForm $record) => request()->has('recipient_id'))
                ->reactive()
                ->afterStateUpdated(fn ($state) => Livewire::emit('recipientSelected', $state)),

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
                ->suffix('ml')
                ->disabled()
                ->afterStateUpdated(function ($state, callable $set) {
                    $weight = $state['weight'] ?? 0;
                    $volumeNeededPerDay = $state['volume_needed_per_day'] ?? 0;
                    $set('feeding_volume_per_day', $weight * $volumeNeededPerDay);
                }),

            Forms\Components\TextInput::make('safety_volume')
                ->label('Satiety Volume')
                ->numeric()
                ->minValue(0)
                ->suffix('ml')
                ->disabled()
                ->afterStateUpdated(function ($state, callable $set) {
                    $weight = $state['weight'] ?? 0;
                    $volumeNeededPerDay = $state['volume_needed_per_day'] ?? 0;
                    $set('safety_volume', ($weight * $volumeNeededPerDay) / 8);
                }),

            Forms\Components\DatePicker::make('date_of_use')
                ->label('Date of Use')
                ->required()
                ->minDate(now()),

            Forms\Components\Section::make('Order Forms Table')
                ->schema([
                    CreateOrderFormWidget::make()
                ])
                ->hidden(fn ($get) => $get('recipient_id') === null),
        ]);
    }


    

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrderForms::route('/'),
            'create' => Pages\CreateOrderForm::route('/create'),
            'edit' => Pages\EditOrderForm::route('/{record}/edit'),
        ];
    }

    public static function getWidgets(): array
    {
        return [
            CreateOrderFormWidget::class,
        ];
    }
}
