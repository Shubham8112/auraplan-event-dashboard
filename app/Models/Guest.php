<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'email',
        'phone',
        'rsvp_status',
        'dietary_requirements',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
