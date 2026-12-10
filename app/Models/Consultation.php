<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consultation extends Model
{
    protected $fillable = [
        'code',
        'user_id',
        'service_id',
        'medicine_id',
        'patient_age',
        'patient_weight_kg',
        'allergies',
        'current_medications',
        'complaint',
        'has_red_flag',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'patient_age' => 'integer',
            'patient_weight_kg' => 'decimal:2',
            'has_red_flag' => 'boolean',
        ];
    }

    public function patient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(ConsultationService::class, 'service_id');
    }

    public function medicine(): BelongsTo
    {
        return $this->belongsTo(Medicine::class, 'medicine_id');
    }

    public function redFlags(): BelongsToMany
    {
        return $this->belongsToMany(RedFlagSymptom::class, 'consultation_red_flags');
    }

    public function response(): HasOne
    {
        return $this->hasOne(ConsultationResponse::class);
    }
}
