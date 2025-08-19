<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'ic_number_passport', 'date_of_birth', 'donor_number', 'contact_number',
        'resident_address', 'marital_status', 'religion', 'ethnicity', 'occupation', 'email',
        'spouse_name', 'spouse_ic_number_passport', 'spouse_date_of_birth', 'spouse_contact_number',
        'spouse_resident_address', 'spouse_religion', 'spouse_ethnicity', 'spouse_occupation',
        'spouse_email', 'number_of_children', 'number_of_pregnancies', 'last_child_birth_date',
        'antenatal_screening', 'current_medical_surgical_problems', 'past_medical_surgical_problems',
        'donor_registration_form', 'donor_consent_form', 'milk_kinship_certificate', 'milk_deposit_date',
        'amount', 'milk_number', 'milk_screening_record',
    ];
}
