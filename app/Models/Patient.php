<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'user_id', 'full_name', 'passport_number', 'date_of_birth',
        'gender', 'nationality', 'phone', 'address', 'district',
        'destination_country', 'visa_type', 'agency_id', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agency()
    {
        return $this->belongsTo(User::class, 'agency_id');
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function testResults()
    {
        return $this->hasMany(TestResult::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }
}