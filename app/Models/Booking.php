<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    

    protected $fillable = [
        'user_id',
        'service_id',
        'event_date',
        'start_time',
        'end_time',
        'event_type',
        'venue_name',
        'venue_address',
        'expected_guests',
        'special_requests',
        'total_price',
        'status'
    ];

    protected $casts = [
        'event_date' => 'date',
        'total_price' => 'decimal:2'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }


}
