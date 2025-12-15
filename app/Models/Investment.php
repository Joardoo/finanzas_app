<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    // Permitimos rellenar estos datos
    protected $fillable = [
        'user_id',
        'account_id',    // Para vincularlo a una cuenta (Ej: Indexa)
        'name',
        'ticker',
        'type',          // 'variable' o 'fixed'
        'invested_amount',
        'current_value',
        'date'
    ];

    // Tratamos la fecha como fecha real
    protected $casts = [
        'date' => 'date',
    ];

    // --- RELACIONES ---

    // Una inversión pertenece a una Cuenta (opcional)
    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    // --- CÁLCULOS VIRTUALES (No se guardan en BD, se calculan al vuelo) ---

    // Beneficio en Euros (Valor Actual - Lo Invertido)
    public function getProfitAttribute()
    {
        return $this->current_value - $this->invested_amount;
    }

    // Rentabilidad en Porcentaje
    public function getRoiAttribute()
    {
        if ($this->invested_amount == 0) return 0;
        
        return (($this->current_value - $this->invested_amount) / $this->invested_amount) * 100;
    }
}