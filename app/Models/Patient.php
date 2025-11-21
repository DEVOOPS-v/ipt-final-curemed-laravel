<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;

class Patient extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'birthdate',
        'email',
        'phone',
    ];

    // Relationship: Patient has many appointments
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

}