<?php 
namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Donor;

class DonorForm extends Component
{
    public $name;
    public $ic_number_passport;
    public $date_of_birth;
    public $donor_number;
    public $contact_number;
    public $resident_address;
    public $marital_status;
    public $religion;
    public $ethnicity;
    public $occupation;
    public $email;
    public $spouse_name;
    public $spouse_ic_number_passport;
    public $spouse_date_of_birth;
    public $spouse_contact_number;
    public $spouse_resident_address;
    public $spouse_religion;
    public $spouse_ethnicity;
    public $spouse_occupation;
    public $spouse_email;
    public $number_of_children;
    public $number_of_pregnancies;
    public $last_child_birth_date;
    public $antenatal_screening;
    public $current_medical_surgical_problems;
    public $past_medical_surgical_problems;
    public $donor_registration_form;
    public $donor_consent_form;
    public $milk_kinship_certificate;
    public $milk_deposit_date;
    public $amount;
    public $milk_number;
    public $milk_screening_record;

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'ic_number_passport' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'donor_number' => 'required|string|max:255',
            'contact_number' => 'required|string|max:255',
            'resident_address' => 'required|string',
            'marital_status' => 'required|string|max:255',
            'religion' => 'nullable|string|max:255',
            'ethnicity' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'email' => 'required|string|email|max:255',
            'spouse_name' => 'nullable|string|max:255',
            'spouse_ic_number_passport' => 'nullable|string|max:255',
            'spouse_date_of_birth' => 'nullable|date',
            'spouse_contact_number' => 'nullable|string|max:255',
            'spouse_resident_address' => 'nullable|string',
            'spouse_religion' => 'nullable|string|max:255',
            'spouse_ethnicity' => 'nullable|string|max:255',
            'spouse_occupation' => 'nullable|string|max:255',
            'spouse_email' => 'nullable|string|email|max:255',
            'number_of_children' => 'nullable|integer',
            'number_of_pregnancies' => 'nullable|integer',
            'last_child_birth_date' => 'nullable|date',
            'antenatal_screening' => 'nullable|string',
            'current_medical_surgical_problems' => 'nullable|string',
            'past_medical_surgical_problems' => 'nullable|string',
            'donor_registration_form' => 'nullable|file',
            'donor_consent_form' => 'nullable|file',
            'milk_kinship_certificate' => 'nullable|file',
            'milk_deposit_date' => 'nullable|date',
            'amount' => 'nullable|numeric',
            'milk_number' => 'nullable|string|max:255',
            'milk_screening_record' => 'nullable|file',
        ]);

        Donor::create($this->validate());

        session()->flash('message', 'Donor created successfully.');

        return redirect()->route('donors.index');
    }

    public function render()
    {
        return view('livewire.donor-form');
    }
}
