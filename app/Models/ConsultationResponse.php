<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConsultationResponse extends Model
{
    protected $fillable = [
        'consultation_id',
        'pharmacist_id',
        'response_type',
        'message',
        'recommended_medicine_id',
        'dosage_instruction',
        'attachment_path',
    ];

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function pharmacist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pharmacist_id');
    }

    public function recommendedMedicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'recommended_medicine_id');
    }
}
