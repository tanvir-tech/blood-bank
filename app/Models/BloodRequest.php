<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloodRequest extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'blood_type_id',
        'patient_name',
        'gender',
        'age',
        'units_needed',
        'division',
        'district',
        'upazila',
        'hospital_name',
        'hospital_address',
        'latitude',
        'longitude',
        'contact_phone',
        'contact_email',
        'status',
        'needed_by',
        'medical_condition',
    ];

    protected $casts = [
        'needed_by' => 'datetime',
        'units_needed' => 'decimal:1',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function bloodType()
    {
        return $this->belongsTo(BloodType::class);
    }

    public function scopeUrgent($query)
    {
        return $query->where('status', 'urgent');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeByBloodType($query, $bloodTypeId)
    {
        return $query->where('blood_type_id', $bloodTypeId);
    }
}
