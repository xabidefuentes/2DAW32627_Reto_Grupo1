<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'idUsuario';
    public $timestamps = false;

    protected $fillable = [
        'username', 'email', 'passwordHash', 'bio', 'fotoPerfil',
        'privacidad', 'tokenConfirmacion', 'confirmado', 'rol',
    ];

    protected $hidden = ['passwordHash', 'tokenConfirmacion'];

    public function publicaciones()
    {
        return $this->hasMany(Publicacion::class, 'idUsuario', 'idUsuario');
    }

    public function seguidores()
    {
        return $this->belongsToMany(Usuario::class, 'sigue', 'idSeguido', 'idSeguidor')
            ->wherePivot('estado', 'aceptado');
    }

    public function siguiendo()
    {
        return $this->belongsToMany(Usuario::class, 'sigue', 'idSeguidor', 'idSeguido')
            ->wherePivot('estado', 'aceptado');
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'participa', 'idUsuario', 'idChat')
            ->withPivot('leido');
    }

    public function esAdmin()
    {
        return $this->rol === 'admin';
    }

    public function iniciales()
    {
        return strtoupper(substr($this->username, 0, 2));
    }

    public function fotoUrl()
    {
        return $this->fotoPerfil ? asset('storage/' . $this->fotoPerfil) : null;
    }

    public function estadoSeguimiento($otro)
    {
        $fila = \DB::table('sigue')
            ->where('idSeguidor', $this->idUsuario)
            ->where('idSeguido', $otro->idUsuario)
            ->first();
        return $fila ? $fila->estado : null;
    }

    public function puedeVerContenidoDe($otro)
    {
        if ($otro->privacidad === 'publica' || $this->idUsuario == $otro->idUsuario || $this->esAdmin()) {
            return true;
        }
        return $this->estadoSeguimiento($otro) === 'aceptado';
    }
}
