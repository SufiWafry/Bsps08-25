<?php

namespace App\Http\Controllers;

use App\Models\Donor; // Import the Donor model
use Illuminate\Http\Request;

class DonorController extends Controller
{
    public function create()
    {
        return view('donors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            // Add validation rules for the form inputs
            'name' => 'required|string|max:255',
            'ic_number' => 'required|string|max:20',
            'passport' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'donor_number' => 'required|string|max:50',
            'contact_number' => 'required|string|max:15',
            'resident_address' => 'required|string|max:255',
            'marital_status' => 'nullable|string|max:50',
            'religion' => 'nullable|string|max:50',
            'ethnicity' => 'nullable|string|max:50',
            'occupation' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            // Add other validation rules as needed
        ]);

        Donor::create($request->all());

        return redirect()->route('donors.index')->with('success', 'Donor created successfully.');
    }
}
