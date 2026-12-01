<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->increments('idUsuario');
            $table->string('username', 50)->unique();
            $table->string('email')->unique();
            $table->string('passwordHash');
            $table->text('bio')->nullable();
            $table->string('fotoPerfil')->nullable();
            $table->timestamp('fechaRegistro')->useCurrent();
            $table->enum('privacidad', ['publica', 'privada'])->default('publica');
            $table->string('tokenConfirmacion', 64)->nullable();
            $table->boolean('confirmado')->default(false);
            $table->enum('rol', ['usuario', 'admin'])->default('usuario');
        });

        Schema::create('publicaciones', function (Blueprint $table) {
            $table->increments('idPublicacion');
            $table->string('imagenUrl');
            $table->string('pieFoto', 500)->nullable();
            $table->string('ubicacion', 100)->nullable();
            $table->timestamp('fechaPublicacion')->useCurrent();
            $table->unsignedInteger('idUsuario');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('etiquetas', function (Blueprint $table) {
            $table->unsignedInteger('idPublicacion');
            $table->unsignedInteger('idUsuario');
            $table->primary(['idPublicacion', 'idUsuario']);
            $table->foreign('idPublicacion')->references('idPublicacion')->on('publicaciones')->onDelete('cascade');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('likes', function (Blueprint $table) {
            $table->unsignedInteger('idUsuario');
            $table->unsignedInteger('idPublicacion');
            $table->timestamp('fecha')->useCurrent();
            $table->primary(['idUsuario', 'idPublicacion']);
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idPublicacion')->references('idPublicacion')->on('publicaciones')->onDelete('cascade');
        });

        Schema::create('comentarios', function (Blueprint $table) {
            $table->increments('idComentario');
            $table->string('texto', 500);
            $table->timestamp('fecha')->useCurrent();
            $table->unsignedInteger('idUsuario');
            $table->unsignedInteger('idPublicacion');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idPublicacion')->references('idPublicacion')->on('publicaciones')->onDelete('cascade');
        });

        Schema::create('sigue', function (Blueprint $table) {
            $table->unsignedInteger('idSeguidor');
            $table->unsignedInteger('idSeguido');
            $table->enum('estado', ['pendiente', 'aceptado'])->default('aceptado');
            $table->timestamp('fecha')->useCurrent();
            $table->primary(['idSeguidor', 'idSeguido']);
            $table->foreign('idSeguidor')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idSeguido')->references('idUsuario')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('chats', function (Blueprint $table) {
            $table->increments('idChat');
            $table->boolean('esGrupo')->default(false);
            $table->string('nombreGrupo', 60)->nullable();
            $table->timestamp('fechaCreacion')->useCurrent();
        });

        Schema::create('participa', function (Blueprint $table) {
            $table->unsignedInteger('idChat');
            $table->unsignedInteger('idUsuario');
            $table->boolean('leido')->default(true);
            $table->primary(['idChat', 'idUsuario']);
            $table->foreign('idChat')->references('idChat')->on('chats')->onDelete('cascade');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('mensajes', function (Blueprint $table) {
            $table->increments('idMensaje');
            $table->text('texto');
            $table->timestamp('fecha')->useCurrent();
            $table->boolean('leido')->default(false);
            $table->unsignedInteger('idChat');
            $table->unsignedInteger('idUsuario');
            $table->foreign('idChat')->references('idChat')->on('chats')->onDelete('cascade');
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
        });

        Schema::create('notificaciones', function (Blueprint $table) {
            $table->increments('idNotificacion');
            $table->string('tipo', 20);
            $table->boolean('leida')->default(false);
            $table->timestamp('fecha')->useCurrent();
            $table->unsignedInteger('idUsuario');
            $table->unsignedInteger('idEmisor');
            $table->unsignedInteger('idPublicacion')->nullable();
            $table->foreign('idUsuario')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idEmisor')->references('idUsuario')->on('usuarios')->onDelete('cascade');
            $table->foreign('idPublicacion')->references('idPublicacion')->on('publicaciones')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
        Schema::dropIfExists('mensajes');
        Schema::dropIfExists('participa');
        Schema::dropIfExists('chats');
        Schema::dropIfExists('sigue');
        Schema::dropIfExists('comentarios');
        Schema::dropIfExists('likes');
        Schema::dropIfExists('etiquetas');
        Schema::dropIfExists('publicaciones');
        Schema::dropIfExists('usuarios');
    }
};
