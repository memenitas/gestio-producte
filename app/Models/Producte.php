<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producte extends Model
{
    use HasFactory;

    // Nom explícit de la taula a la base de dades
    protected $table = 'productes';

    // Camps permesos per a l'assignació massiva des de formularis
    protected $fillable = [
        'nom',
        'descripcio',
        'preu',
        'estoc',
        'visible',
    ];
}
