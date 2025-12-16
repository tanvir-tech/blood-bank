<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'blood_type_id',
        'donation_date',
        'units_donated',
        'status',
        'notes',
        'collection_location',
    ];

    protected $casts = [
        'donation_date' => 'datetime',
        'units_donated' => 'decimal:1',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function bloodType()
    {
        return $this->belongsTo(BloodType::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
