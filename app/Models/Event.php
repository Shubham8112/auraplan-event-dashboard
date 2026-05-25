<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'type',
        'date',
        'location',
        'budget',
    ];

    protected $casts = [
        'date' => 'date',
        'budget' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function budgets()
    {
        return $this->hasMany(Budget::class);
    }

    public function vendors()
    {
        return $this->belongsToMany(Vendor::class)
            ->withPivot('id', 'status', 'contract_price')
            ->withTimestamps();
    }
}
