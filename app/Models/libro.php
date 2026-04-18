<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class libro extends Model
{
    protected $table = 'libros';
    protected $fillable = [
        'titulo',
        'generoliterario',
        'autor',
        'editorial',
        'fotoportada',
    ];
}
