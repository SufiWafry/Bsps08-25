<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;


class MilkBank extends Model
{
    use HasFactory;
    protected $table = 'milk_bank'; // specify the correct table name

    protected $fillable = [
        'milk_number', 
        'expiry_date', 
        'milk_screening_record',
        'donor_id', // Reference to the donor
        'deposit_date', // New field for deposit date
        'deposit_location', // New field for deposit location
        'amount', // New field for amount
        'barcode', // New field for barcode
    ];
    protected static function booted()
    {
        static::creating(function ($milkBank) {
            // Ensure a milk_number is generated if not provided
            if (empty($milkBank->milk_number)) {
                $milkBank->milk_number = 'MILK-' . Str::upper(Str::random(8));
            }

            // Ensure a barcode is generated if not provided
            if (empty($milkBank->barcode)) {
                $milkBank->barcode = 'BARCODE-' . Str::upper(Str::random(12));
            }
        });
    }

    // Add this relationship
    public function donor()
{
    return $this->belongsTo(Donor::class, 'donor_id'); // Explicitly specify the foreign key if necessary
}

}
