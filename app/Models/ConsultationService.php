<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConsultationService extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'requires_screening',
    ];

    protected function casts(): array
    {
        return [
            'requires_screening' => 'boolean',
        ];
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(Consultation::class, 'service_id');
    }
}
