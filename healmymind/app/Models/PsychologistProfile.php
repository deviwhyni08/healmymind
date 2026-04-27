<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PsychologistProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_number',
        'specialization',
        'education',
        'experience_years',
        'expertise',
        'bio',
        'hourly_rate',
        'is_verified',
        'verified_at',
        'verified_by',
        'rejection_reason',
        'document_path'
    ];

    protected $casts = [
        'experience_years' => 'integer',
        'hourly_rate' => 'decimal:2',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'expertise' => 'array'
    ];

    /**
     * Relationship dengan User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relationship dengan admin yang memverifikasi
     */
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Scope untuk psikolog terverifikasi
     */
    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    /**
     * Scope untuk psikolog pending
     */
    public function scopePending($query)
    {
        return $query->where('is_verified', false)->whereNull('rejection_reason');
    }

    /**
     * Scope untuk psikolog ditolak
     */
    public function scopeRejected($query)
    {
        return $query->where('is_verified', false)->whereNotNull('rejection_reason');
    }

    /**
     * Get formatted hourly rate
     */
    public function getFormattedHourlyRateAttribute()
    {
        return 'Rp ' . number_format($this->hourly_rate, 0, ',', '.');
    }

    /**
     * Get expertise as string
     */
    public function getExpertiseStringAttribute()
    {
        $expertiseLabels = [
            'anxiety' => 'Gangguan Kecemasan',
            'depression' => 'Depresi',
            'trauma' => 'Trauma & PTSD',
            'relationship' => 'Masalah Hubungan',
            'family' => 'Konseling Keluarga',
            'career' => 'Pengembangan Karir',
            'stress' => 'Manajemen Stres',
            'self_esteem' => 'Kepercayaan Diri',
            'addiction' => 'Kecanduan',
            'child_psychology' => 'Psikologi Anak',
            'adolescent' => 'Remaja',
            'adult' => 'Dewasa',
            'elderly' => 'Lansia',
            'couple_therapy' => 'Terapi Pasangan',
            'group_therapy' => 'Terapi Kelompok'
        ];

        if (!$this->expertise) {
            return '';
        }

        return collect($this->expertise)
            ->map(function ($exp) use ($expertiseLabels) {
                return $expertiseLabels[$exp] ?? $exp;
            })
            ->implode(', ');
    }
}