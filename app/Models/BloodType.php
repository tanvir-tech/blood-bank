<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Carbon\Carbon;

class BloodType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description'];

    public function donors()
    {
        return $this->hasMany(Donor::class);
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function bloodRequests()
    {
        return $this->hasMany(BloodRequest::class);
    }
}
