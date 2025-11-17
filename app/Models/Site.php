<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Site extends Model
{
    use HasFactory;

    protected $fillable = [
        'entreprise_id',
        'nom',
        'adresse',
        'latitude',
        'longitude',
        'radius',
        'qr_code_path',
    ];

    /**
     * Get the entreprise that owns the site.
     */
    public function entreprise()
    {
        return $this->belongsTo(Entreprise::class);
    }

    /**
     * Get the pointages for the site.
     */
    public function pointages()
    {
        return $this->hasMany(Pointage::class);
    }
}

