<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notificacion extends Model
{
    protected $table = 'notificaciones';
    protected $primaryKey = 'idNotificacion';
    public $timestamps = false;

    protected $fillable = ['tipo', 'leida', 'idUsuario', 'idEmisor', 'idPublicacion'];

    protected $casts = ['fecha' => 'datetime'];

    public function emisor()
    {
        return $this->belongsTo(Usuario::class, 'idEmisor', 'idUsuario');
    }

    public static function crear($idReceptor, $idEmisor, $tipo, $idPublicacion = null)
    {
        if ($idReceptor == $idEmisor) {
            return;
        }
        self::create([
            'tipo' => $tipo,
            'idUsuario' => $idReceptor,
            'idEmisor' => $idEmisor,
            'idPublicacion' => $idPublicacion,
        ]);
    }

    public function texto()
    {
        $textos = [
            'like' => 'le ha gustado tu publicación',
            'comentario' => 'ha comentado tu publicación',
            'seguir' => 'ha empezado a seguirte',
            'solicitud' => 'quiere seguirte',
            'etiqueta' => 'te ha etiquetado en una publicación',
        ];
        return $textos[$this->tipo] ?? $this->tipo;
    }
}
