<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Entreprise extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'adresse',
        'heure_arrivee',
        'tolerance_retard',
    ];

    protected $casts = [
        'heure_arrivee' => 'datetime:H:i',
    ];

    /**
     * Get the users for the entreprise.
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the sites for the entreprise.
     */
    public function sites()
    {
        return $this->hasMany(Site::class);
    }
}

