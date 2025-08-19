<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MilkBankResource\Pages;
use App\Models\MilkBank;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // Import the QrCode class

class MilkBankResource extends Resource
{
    protected static ?string $model = MilkBank::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Milk Bank';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                DatePicker::make('deposit_date')
                    ->label('Date of Deposit')
                    ->required(),
                TextInput::make('deposit_location')
                    ->label('Location of Deposit')
                    ->required(),
                TextInput::make('amount')
                    ->label('Amount M/L')
                    ->required(),
                DatePicker::make('expiry_date')
                    ->label('Expiry Date')
                    ->required(),
                TextInput::make('milk_number')
                    ->label('Milk Number')
                    ->disabled(), // Automatically generated
                TextInput::make('milk_screening_record')
                    ->label('Milk Screening Record')
                    ->required(),
                Select::make('donor_id')
                    ->label('Donor')
                    ->relationship('donor', 'name')
                    ->required(),
                TextInput::make('barcode')
                    ->label('Barcode')
                    ->disabled(), // Automatically generated
                Forms\Components\Placeholder::make('qr_code')
                    ->label('Generated QR Code')
                    ->content(function ($record) {
                        if ($record && $record->barcode) {
                            return QrCode::size(200)->generate($record->barcode);
                        }
                        return '';
                    }),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                TextColumn::make('deposit_date')->label('Date of Deposit')->date(),
                TextColumn::make('deposit_location')->label('Location of Deposit'),
                TextColumn::make('amount')->label('Amount M/L'),
                TextColumn::make('milk_number')->label('Milk Number'),
                TextColumn::make('milk_screening_record')->label('Milk Screening Record'),
                TextColumn::make('donor.name')->label('Donor'),
                TextColumn::make('barcode')->label('Barcode'),
            ])
            ->filters([
                Tables\Filters\Filter::make('barcode')
                    ->query(fn ($query, $search) => $query->where('barcode', 'like', "%{$search}%"))
                    ->label('Search by Barcode'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMilkBanks::route('/'),
            'create' => Pages\CreateMilkBank::route('/create'),
            'edit' => Pages\EditMilkBank::route('/{record}/edit'),
        ];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        return $record->barcode;
    }

    public static function getGlobalSearchResultUrl(Model $record): ?string
    {
        return route('filament.resources.milk-bank.edit', $record);
    }

    public static function getGlobalSearchableAttributes(): array
    {
        return ['barcode', 'milk_number'];
    }

    // Add this boot method if it's not already defined in the parent class
    protected static function boot()
    {
        parent::boot();

        static::creating(function (MilkBank $record) {
            $record->milk_number = 'MILK-' . Str::upper(Str::random(8)); // Generate a unique milk number
            $record->barcode = 'BARCODE-' . Str::upper(Str::random(12)); // Generate a unique barcode
        });
    }
}
