<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pointage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'site_id',
        'type',
        'latitude',
        'longitude',
        'heure',
        'is_late',
    ];

    protected $casts = [
        'heure' => 'datetime',
        'is_late' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    /**
     * Get the user that owns the pointage.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the site that owns the pointage.
     */
    public function site()
    {
        return $this->belongsTo(Site::class);
    }
}

