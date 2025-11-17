<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HorairePersonnalise extends Model
{
    use HasFactory;

    protected $table = 'horaires_personnalises';

    protected $fillable = [
        'user_id',
        'debut',
        'fin',
    ];

    protected $casts = [
        'debut' => 'datetime:H:i',
        'fin' => 'datetime:H:i',
    ];

    /**
     * Get the user that owns the horaire personnalisé.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

