<?php

namespace App\Filament\Resources\RecipientResource\Pages;

use App\Filament\Resources\RecipientResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Actions\ActionGroup;
use Filament\Actions\Action;
use App\Models\OrderForm;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\OrderFormResource;

class EditRecipient extends EditRecord
{
    protected static string $resource = RecipientResource::class;

    /**
     * Get the header actions for the edit page.
     *
     * @return array
     */
    protected function getHeaderActions(): array
    {
        return [
            ActionGroup::make([
                // Create a new Order Form button
                Action::make('createOrderForm')
                    ->label('Create Order Form')
                    ->url(fn (): string => 
                        OrderFormResource::getUrl('index', ['recipient_id' => $this->record->id])
                    )
                    ->icon('heroicon-o-plus')
                    ->color('success'),

                // View all Order Forms button
               
            ]),
        ];
    }

    /**
     * Get the table query for the list of order forms related to the recipient.
     *
     * @return Builder
     */
    protected function getTableQuery(): Builder
    {
        return OrderForm::query()->where('recipient_id', $this->record->id);
    }

    /**
     * Get the table columns to display in the list of order forms.
     *
     * @return array
     */
    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('days_of_life')->label('Days of Life'),
            TextColumn::make('volume_needed_per_day')->label('Volume Needed per Day')->suffix(' ml'),
            TextColumn::make('weight')->label('Weight (kg)'),
            TextColumn::make('feeding_volume_per_day')->label('Feeding Volume per Day')->suffix(' ml'),
            TextColumn::make('safety_volume')->label('Safety Volume')->suffix(' ml'),
            TextColumn::make('date_of_use')->label('Date of Use')->date(),
        ];
    }
}
