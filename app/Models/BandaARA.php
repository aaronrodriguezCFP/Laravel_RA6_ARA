<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BandaARA extends Model
{
    use HasFactory;

    // Tabla específica para evitar errores de pluralización con iniciales
    protected $table = 'bandas_ara';

    protected $fillable = ['nombre', 'genero', 'anio_formacion', 'descripcion'];
}
