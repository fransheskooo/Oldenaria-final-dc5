<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'room_id',
        'guest_name',
        'guest_email',
        'check_in_date',
        'check_out_date',
        'guests_count',
        'total_price',
        'status',
        'checked_in_at',
        'checked_out_at',
    ];

    protected $casts = [
        'check_in_date' => 'date',
        'check_out_date' => 'date',
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
    ];

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function checkIn()
    {
        $this->update(['status' => 'checked_in', 'checked_in_at' => now()]);
    }

    public function checkOut()
    {
        $this->update(['status' => 'checked_out', 'checked_out_at' => now()]);
    }
}
