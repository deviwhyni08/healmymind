<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_number',
        'user_id',
        'psychologist_id',
        'psychologist_name',
        'schedule_datetime',
        'package_type',
        'package_name',
        'package_price',
        'discount',
        'total_price',
        'payment_method',
        'notes',
        'status'
    ];

    protected $casts = [
        'schedule_datetime' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function psychologist()
    {
        return $this->belongsTo(User::class, 'psychologist_id');
    }

    public function messages()
    {
        return $this->hasMany(ChatMessage::class);
    }
}