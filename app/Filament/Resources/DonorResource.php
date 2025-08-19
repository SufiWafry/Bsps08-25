<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DonorResource\Pages;
use App\Models\Donor;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;

class DonorResource extends Resource
{
    protected static ?string $model = Donor::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Donors';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\TextInput::make('ic_number_passport')->label('IC number/ Passport')->required(),
                        Forms\Components\DatePicker::make('date_of_birth')->label('Date of birth')->required(),
                        Forms\Components\TextInput::make('donor_number')->required(),
                        Forms\Components\TextInput::make('contact_number')->required(),
                        Forms\Components\Textarea::make('resident_address')->required(),
                        Forms\Components\Select::make('marital_status')
                            ->options([
                                'single' => 'Single',
                                'married' => 'Married',
                                'divorced' => 'Divorced',
                                'widowed' => 'Widowed',
                            ])->required(),
                        Forms\Components\TextInput::make('religion'),
                        Forms\Components\TextInput::make('ethnicity'),
                        Forms\Components\TextInput::make('occupation'),
                        Forms\Components\TextInput::make('email')->required(),
                    
                
                        Forms\Components\TextInput::make('spouse_name')->label('Spouse Name'),
                        Forms\Components\TextInput::make('spouse_ic_number_passport')->label('Spouse IC number/ Passport'),
                        Forms\Components\DatePicker::make('spouse_date_of_birth')->label('Spouse Date of birth'),
                        Forms\Components\TextInput::make('spouse_contact_number')->label('Spouse Contact number'),
                        Forms\Components\Textarea::make('spouse_resident_address')->label('Spouse Resident address'),
                        Forms\Components\TextInput::make('spouse_religion')->label('Spouse Religion'),
                        Forms\Components\TextInput::make('spouse_ethnicity')->label('Spouse Ethnicity'),
                        Forms\Components\TextInput::make('spouse_occupation')->label('Spouse Occupation'),
                        Forms\Components\TextInput::make('spouse_email')->label('Spouse Email'),
                
                        Forms\Components\TextInput::make('number_of_children')->numeric()->label('Number of children (Including stillbirths)'),
                        Forms\Components\TextInput::make('number_of_pregnancies')->numeric()->label('Number of pregnancies'),
                        Forms\Components\DatePicker::make('last_child_birth_date')->label('Last child birth date'),
                        Forms\Components\Textarea::make('antenatal_screening')->label('Antenatal screening – HIV/ VDRL/ HepB'),
               
                        Forms\Components\Textarea::make('current_medical_surgical_problems')->label('Current Medical/ Surgical problems'),
                        Forms\Components\Textarea::make('past_medical_surgical_problems')->label('Past Medical/ Surgical problems'),
                   
                        Forms\Components\FileUpload::make('donor_registration_form')->label('Donor registration form'),
                        Forms\Components\FileUpload::make('donor_consent_form')->label('Donor consent form'),
                        Forms\Components\FileUpload::make('milk_kinship_certificate')->label('Milk kinship certificate'),
                   
                        
                   
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name'),
                Tables\Columns\TextColumn::make('ic_number_passport')->label('IC number/ Passport'),
                Tables\Columns\TextColumn::make('date_of_birth')->date(),
                Tables\Columns\TextColumn::make('donor_number'),
                Tables\Columns\TextColumn::make('contact_number'),
                Tables\Columns\TextColumn::make('resident_address'),
                Tables\Columns\TextColumn::make('marital_status'),
                Tables\Columns\TextColumn::make('religion'),
                Tables\Columns\TextColumn::make('ethnicity'),
                Tables\Columns\TextColumn::make('occupation'),
                Tables\Columns\TextColumn::make('email'),

                Tables\Columns\TextColumn::make('donor_registration_form')
                    ->label('Donor registration form')
                    ->formatStateUsing(function ($state) {
                        return $state ? '<a href="' . asset('storage/' . $state) . '" target="_blank">View</a>' : 'No file';
                    })
                    ->html(),
                Tables\Columns\TextColumn::make('donor_consent_form')
                    ->label('Donor consent form')
                    ->formatStateUsing(function ($state) {
                        return $state ? '<a href="' . asset('storage/' . $state) . '" target="_blank">View</a>' : 'No file';
                    })
                    ->html(),
                Tables\Columns\TextColumn::make('milk_kinship_certificate')
                    ->label('Milk kinship certificate')
                    ->formatStateUsing(function ($state) {
                        return $state ? '<a href="' . asset('storage/' . $state) . '" target="_blank">View</a>' : 'No file';
                    })
                    ->html(),
                Tables\Columns\TextColumn::make('milk_screening_record')
                    ->label('Milk screening record')
                    ->formatStateUsing(function ($state) {
                        return $state ? '<a href="' . asset('storage/' . $state) . '" target="_blank">View</a>' : 'No file';
                    })
                    ->html(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDonors::route('/'),
            'create' => Pages\CreateDonor::route('/create'),
            'edit' => Pages\EditDonor::route('/{record}/edit'),
        ];
    }
}
