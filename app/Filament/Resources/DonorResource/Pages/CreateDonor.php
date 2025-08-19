<?php

namespace App\Filament\Resources\DonorResource\Pages;

use App\Filament\Resources\DonorResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms;
use Filament\Forms\Components\Card;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;

class CreateDonor extends CreateRecord
{
    protected static string $resource = DonorResource::class;

    protected function getFormSchema(): array
    {
        return [
            Card::make([
                TextInput::make('name')->required()->label('Name'),
                TextInput::make('ic_number_passport')->required()->label('IC number/ Passport'),
                DatePicker::make('date_of_birth')->required()->label('Date of birth'),
                TextInput::make('donor_number')->required()->label('Donor number'),
                TextInput::make('contact_number')->required()->label('Contact number'),
                Textarea::make('resident_address')->required()->label('Resident address'),
                Select::make('marital_status')->options([
                    'single' => 'Single',
                    'married' => 'Married',
                    'divorced' => 'Divorced',
                    'widowed' => 'Widowed',
                ])->required()->label('Marital status'),
                TextInput::make('religion')->label('Religion'),
                TextInput::make('ethnicity')->label('Ethnicity'),
                TextInput::make('occupation')->label('Occupation'),
                TextInput::make('email')->required()->label('Email'),
            ])->columns(2),

            Card::make([
                TextInput::make('spouse_name')->label('Name'),
                TextInput::make('spouse_ic_number_passport')->label('IC number/ Passport'),
                DatePicker::make('spouse_date_of_birth')->label('Date of birth'),
                TextInput::make('spouse_contact_number')->label('Contact number'),
                Textarea::make('spouse_resident_address')->label('Resident address'),
                TextInput::make('spouse_religion')->label('Religion'),
                TextInput::make('spouse_ethnicity')->label('Ethnicity'),
                TextInput::make('spouse_occupation')->label('Occupation'),
                TextInput::make('spouse_email')->label('Email'),
            ])->columns(2),

            Card::make([
                TextInput::make('number_of_children')->numeric()->label('Number of children (Including stillbirths)'),
                TextInput::make('number_of_pregnancies')->numeric()->label('Number of pregnancies'),
                DatePicker::make('last_child_birth_date')->label('Last child birth date'),
                Textarea::make('antenatal_screening')->label('Antenatal screening – HIV/ VDRL/ HepB'),
            ])->columns(2),

            Card::make([
                Textarea::make('current_medical_surgical_problems')->label('Current Medical/ Surgical problems'),
                Textarea::make('past_medical_surgical_problems')->label('Past Medical/ Surgical problems'),
            ])->columns(2),

            Card::make([
                FileUpload::make('donor_registration_form')->label('Donor registration form'),
                FileUpload::make('donor_consent_form')->label('Donor consent form'),
                FileUpload::make('milk_kinship_certificate')->label('Milk kinship certificate'),
            ])->columns(2),

            
        ];
    }
}
