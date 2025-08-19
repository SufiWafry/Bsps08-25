<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class OrderForm extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'recipient_id',
        'days_of_life',
        'gestation_age',
        'volume_needed_per_day',
        'weight',
        'feeding_volume_per_day',
        'safety_volume',
        'date_of_use',
        'status',
        'notes',
        'milkbank_id',
    ];

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(Recipient::class, 'recipient_id');
    }
    public function milkbank() { return $this->belongsTo(MilkBank::class, 'milkbank_id'); }
}