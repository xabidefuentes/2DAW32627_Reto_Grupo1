<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mensaje extends Model
{
    protected $table = 'mensajes';
    protected $primaryKey = 'idMensaje';
    public $timestamps = false;

    protected $fillable = ['texto', 'idChat', 'idUsuario'];

    protected $casts = ['fecha' => 'datetime', 'leido' => 'boolean'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }
}
