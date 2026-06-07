<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TestResult extends Model
{
    protected $fillable = [
        'patient_id', 'appointment_id', 'blood_group',
        'hbsag', 'vdrl', 'hiv', 'hemoglobin', 'wbc', 'platelet',
        'urine_analysis', 'xray_result', 'xray_image_path',
        'blood_pressure', 'pulse', 'height', 'weight', 'vision',
        'reviewed_by', 'overall_status', 'doctor_notes', 'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }
}