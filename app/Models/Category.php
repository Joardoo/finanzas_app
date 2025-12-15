<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Permitimos guardar estos datos
    protected $fillable = ['user_id', 'name', 'type', 'color'];

    // Relación: Una categoría tiene muchas transacciones
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}