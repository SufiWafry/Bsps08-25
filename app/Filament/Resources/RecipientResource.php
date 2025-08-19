<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecipientResource\Pages;
use App\Models\Recipient;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class RecipientResource extends Resource
{
    protected static ?string $model = Recipient::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                // Personal Information
                Forms\Components\TextInput::make('name')->label('Name')->required(),
                Forms\Components\TextInput::make('ic_number_passport')->label('IC number/ Passport')->required(),
                Forms\Components\DatePicker::make('date_of_birth')->label('Date of birth')->required(),
                Forms\Components\TextInput::make('ethnicity')->label('Ethnicity'),
                Forms\Components\TextInput::make('religion')->label('Religion'),
                Forms\Components\TextInput::make('link_patient_record')->label("Link: Patient’s record (HIS)"),

                // Parents/Guardian Information
                Forms\Components\TextInput::make('parent_name')->label('Parent/Guardian Name')->required(),
                Forms\Components\TextInput::make('parent_ic_number_passport')->label('Parent IC number/ Passport')->required(),
                Forms\Components\DatePicker::make('parent_date_of_birth')->label('Parent Date of birth')->required(),
                Forms\Components\TextInput::make('parent_ethnicity')->label('Parent Ethnicity'),
                Forms\Components\TextInput::make('parent_religion')->label('Parent Religion'),
                Forms\Components\Select::make('parent_marital_status')->label('Parent Marital status')->options([
                    'single' => 'Single',
                    'married' => 'Married',
                    'divorced' => 'Divorced',
                    'widowed' => 'Widowed',
                ]),
                Forms\Components\TextInput::make('parent_contact_number')->label('Parent Contact number'),
                Forms\Components\Textarea::make('parent_resident_address')->label('Parent Resident address'),
                Forms\Components\TextInput::make('parent_occupation')->label('Parent Occupation'),

                // E-Documents
                Forms\Components\FileUpload::make('parent_consent_form')->label('Parents/Guardian consent form'),
                Forms\Components\FileUpload::make('milk_kinship_certificate')->label('Milk kinship certificate'),
                
                

                ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name'),
                Tables\Columns\TextColumn::make('ic_number_passport')->label('IC number/ Passport'),
                Tables\Columns\TextColumn::make('date_of_birth')->label('Date of birth')->date(),
                Tables\Columns\TextColumn::make('parent_name')->label('Parent/Guardian Name'),
                ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecipients::route('/'),
            'create' => Pages\CreateRecipient::route('/create'),
            'edit' => Pages\EditRecipient::route('/{record}/edit'),
        ];
    }
}
