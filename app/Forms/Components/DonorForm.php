<?php
namespace App\Forms\Components;

use Filament\Forms\Components\{Card, FileUpload, Grid, Select, TextInput, Textarea, DatePicker};
use Filament\Forms\Components\Form;

class DonorForm extends Form
{
    public function getFormSchema(): array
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
                TextInput::make('spouse_name')->label('Spouse Name'),
                TextInput::make('spouse_ic_number_passport')->label('Spouse IC number/ Passport'),
                DatePicker::make('spouse_date_of_birth')->label('Spouse Date of birth'),
                TextInput::make('spouse_contact_number')->label('Spouse Contact number'),
                Textarea::make('spouse_resident_address')->label('Spouse Resident address'),
                TextInput::make('spouse_religion')->label('Spouse Religion'),
                TextInput::make('spouse_ethnicity')->label('Spouse Ethnicity'),
                TextInput::make('spouse_occupation')->label('Spouse Occupation'),
                TextInput::make('spouse_email')->label('Spouse Email'),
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

            Card::make([
                DatePicker::make('milk_deposit_date')->label('Date and location of deposit'),
                TextInput::make('amount')->numeric()->label('Amount'),
                TextInput::make('milk_number')->label('Milk number'),
                FileUpload::make('milk_screening_record')->label('Milk screening record'),
            ])->columns(2),
        ];
    }
}
