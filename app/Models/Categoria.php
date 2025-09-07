<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
    ];

    public function contenidos()
    {
        return $this->hasMany(Contenido::class, 'categoria_id');
    }
}
