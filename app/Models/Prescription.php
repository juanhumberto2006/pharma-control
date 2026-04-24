<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'prescription_number', 'patient_id', 'sale_id',
        'doctor_name', 'doctor_license', 'diagnosis',
        'medications', 'photo_path', 'prescribed_date',
        'expiry_date', 'status',
    ];

    protected $casts = [
        'prescribed_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'activa' => 'Activa',
            'usada' => 'Usada',
            'vencida' => 'Vencida',
            'anulada' => 'Anulada',
            default => 'Desconocido',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'activa' => 'bg-green-100 text-green-800',
            'usada' => 'bg-gray-100 text-gray-800',
            'vencida' => 'bg-red-100 text-red-800',
            'anulada' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }
}
