<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'date_of_birth',
        'gender',
        'address',
        'profile_image',
        'is_active'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_active' => 'boolean'
        ];
    }


    /**
     * Relationship dengan PsychologistProfile
     */
    public function psychologistProfile()
    {
        return $this->hasOne(PsychologistProfile::class);
    }

    /**
     * Relationship dengan Appointment sebagai user
     */
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Relationship dengan Appointment sebagai psychologist
     */
    public function psychologistAppointments()
    {
        return $this->hasMany(Appointment::class, 'psychologist_id');
    }

    /**
     * Scope untuk admin users
     */
    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    /**
     * Scope untuk psychologist users
     */
    public function scopePsychologists($query)
    {
        return $query->where('role', 'psychologist');
    }

    /**
     * Scope untuk regular users
     */
    public function scopeUsers($query)
    {
        return $query->where('role', 'user');
    }

    /**
     * Scope untuk active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check jika user adalah admin
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    /**
     * Check jika user adalah psychologist
     */
    public function isPsychologist()
    {
        return $this->role === 'psychologist';
    }

    /**
     * Check jika user adalah regular user
     */
    public function isUser()
    {
        return $this->role === 'user';
    }

    /**
     * Check jika psychologist sudah terverifikasi
     */
    public function isVerifiedPsychologist()
    {
        return $this->isPsychologist() && 
               $this->psychologistProfile && 
               $this->psychologistProfile->is_verified;
    }

    /**
     * Get total appointments count
     */
    public function getTotalAppointmentsAttribute()
    {
        return $this->appointments()->count();
    }

    /**
     * Get completed appointments count
     */
    public function getCompletedAppointmentsAttribute()
    {
        return $this->appointments()->where('status', 'completed')->count();
    }

    /**
     * Get upcoming appointments
     */
    public function getUpcomingAppointmentsAttribute()
    {
        return $this->appointments()
            ->where('status', 'confirmed')
            ->where('appointment_date', '>', now())
            ->count();
    }

  
}