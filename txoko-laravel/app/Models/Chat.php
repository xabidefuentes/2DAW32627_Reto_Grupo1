<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats';
    protected $primaryKey = 'idChat';
    public $timestamps = false;

    protected $fillable = ['esGrupo', 'nombreGrupo'];

    public function participantes()
    {
        return $this->belongsToMany(Usuario::class, 'participa', 'idChat', 'idUsuario')
            ->withPivot('leido');
    }

    public function mensajes()
    {
        return $this->hasMany(Mensaje::class, 'idChat', 'idChat')->orderBy('fecha');
    }

    public function ultimoMensaje()
    {
        return $this->hasOne(Mensaje::class, 'idChat', 'idChat')->latestOfMany('idMensaje');
    }

    public function titulo($yo)
    {
        if ($this->esGrupo) {
            return $this->nombreGrupo;
        }
        $otro = $this->participantes->firstWhere('idUsuario', '!=', $yo->idUsuario);
        return $otro ? $otro->username : 'Chat';
    }
}
