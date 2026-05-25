<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'location',
        'price_level',
        'min_price',
        'rating',
        'contact_email',
        'contact_phone',
        'description',
    ];

    protected $casts = [
        'min_price' => 'decimal:2',
        'rating' => 'decimal:1',
    ];

    public function events()
    {
        return $this->belongsToMany(Event::class)
            ->withPivot('id', 'status', 'contract_price')
            ->withTimestamps();
    }
}
