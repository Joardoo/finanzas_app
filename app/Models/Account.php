<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use NumberFormatter;

class Account extends Model
{
    use HasFactory;

    // 1. Asignación masiva: Permitimos que estos campos se guarden de golpe
    protected $fillable = [
        'user_id', 
        'name', 
        'type', 
        'balance', 
        'color'
    ];

    // 2. Relaciones
    // Una cuenta "pertenece" a un Usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Una cuenta "tiene muchas" Transacciones
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
    public function getSaldoEuroAttribute()
    {
        // Forma manual
        return number_format($this->balance, 2, ',', '.') . ' €';
    }
    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
}