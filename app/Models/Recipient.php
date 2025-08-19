<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    use HasFactory;
    

    protected $fillable = [
        'name', 'ic_number_passport', 'date_of_birth', 'ethnicity', 'religion', 'link_patient_record',
        'parent_name', 'parent_ic_number_passport', 'parent_date_of_birth', 'parent_ethnicity', 'parent_religion',
        'parent_marital_status', 'parent_contact_number', 'parent_resident_address', 'parent_occupation',
        'parent_consent_form', 'milk_kinship_certificate', 'feeding_requirement_calculation',
        'feeding_date_time', 'milk_number', 'amount', 'feeding_record_assessment',
    ];

    public function orderForms()
{
    return $this->hasMany(OrderForm::class, 'recipient_id');
}
}
