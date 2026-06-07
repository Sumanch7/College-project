<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'patient_id', 'appointment_date', 'appointment_time',
        'status', 'token_number', 'notes', 'sms_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'sms_sent_at'      => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function testResult()
    {
        return $this->hasOne(TestResult::class);
    }
}