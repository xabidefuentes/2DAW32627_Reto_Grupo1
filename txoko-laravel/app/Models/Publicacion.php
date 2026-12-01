<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    protected $table = 'publicaciones';
    protected $primaryKey = 'idPublicacion';
    public $timestamps = false;

    protected $fillable = ['imagenUrl', 'pieFoto', 'ubicacion', 'idUsuario'];

    protected $casts = ['fechaPublicacion' => 'datetime'];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'idUsuario', 'idUsuario');
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class, 'idPublicacion', 'idPublicacion')->orderBy('fecha');
    }

    public function likes()
    {
        return $this->belongsToMany(Usuario::class, 'likes', 'idPublicacion', 'idUsuario');
    }

    public function etiquetados()
    {
        return $this->belongsToMany(Usuario::class, 'etiquetas', 'idPublicacion', 'idUsuario');
    }

    public function urlImagen()
    {
        return asset('storage/' . $this->imagenUrl);
    }

    public function leDioLike($usuario)
    {
        return $this->likes->contains('idUsuario', $usuario->idUsuario);
    }

    public function textoAlt()
    {
        $alt = 'Foto de ' . $this->usuario->username;
        if ($this->pieFoto) {
            $alt .= ': ' . $this->pieFoto;
        }
        if ($this->ubicacion) {
            $alt .= '. Lugar: ' . $this->ubicacion;
        }
        if ($this->etiquetados->count() > 0) {
            $alt .= '. Con ' . $this->etiquetados->pluck('username')->join(', ');
        }
        return $alt;
    }
}
