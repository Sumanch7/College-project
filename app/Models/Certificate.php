<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    protected $fillable = [
        'patient_id', 'test_result_id', 'approved_by',
        'certificate_number', 'fitness_status', 'destination_country',
        'pdf_path', 'issued_at', 'approved_at', 'status',
    ];

    protected function casts(): array
    {
        return [
            'issued_at'   => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function testResult()
    {
        return $this->belongsTo(TestResult::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}