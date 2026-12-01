<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comentario extends Model
{
    protected $table = 'comentarios';
    protected $primaryKey = 'idComentario';
    public $timestamps = false;

    protected $fillable = ['texto', 'idUsuario', 'idPublicacion'];

    protected $casts = ['fecha' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'idPublicacion', 'idPublicacion');
    }
}
