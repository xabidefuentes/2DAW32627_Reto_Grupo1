<?php

namespace Tests\Feature;

use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TxokoTest extends TestCase
{
    use RefreshDatabase;

    private function usuario($nombre, $rol = 'usuario')
    {
        return Usuario::create([
            'username' => $nombre, 'email' => "$nombre@test.com",
            'passwordHash' => bcrypt('12345678'), 'confirmado' => true, 'rol' => $rol,
        ]);
    }

    public function test_sin_sesion_va_al_acceso()
    {
        $this->get('/')->assertRedirect('/acceso');
        $this->get('/acceso')->assertOk()->assertSee('Crear cuenta');
    }

    public function test_registro_confirmacion_y_login()
    {
        $this->post('/registro', [
            'username' => 'nuevo', 'email' => 'n@test.com',
            'password' => '12345678', 'password_confirmation' => '12345678',
        ])->assertRedirect('/acceso');

        $this->post('/login', ['email' => 'n@test.com', 'password' => '12345678'])->assertSessionHasErrors('email');

        $u = Usuario::where('username', 'nuevo')->first();
        $this->assertNotEquals('12345678', $u->passwordHash);
        $this->get('/confirmar/' . $u->tokenConfirmacion)->assertOk()->assertSee('Cuenta confirmada');

        $this->post('/login', ['email' => 'n@test.com', 'password' => '12345678'])->assertRedirect('/');
        $this->get('/')->assertOk()->assertSee('Inicio');
    }

    public function test_publicar_like_y_comentar()
    {
        Storage::fake('public');
        $ane = $this->usuario('ane');
        $iker = $this->usuario('iker');

        $this->withSession(['idUsuario' => $ane->idUsuario])
            ->post('/publicar', [
                'imagen' => UploadedFile::fake()->image('foto.jpg'),
                'pieFoto' => 'Surf en Muskiz', 'etiquetas' => 'iker',
            ])->assertRedirect();

        $p = Publicacion::first();
        $this->assertEquals(1, $p->etiquetados()->count());

        $sesionIker = ['idUsuario' => $iker->idUsuario];
        $this->withSession($sesionIker)->post("/p/{$p->idPublicacion}/like")->assertRedirect();
        $this->withSession($sesionIker)->post("/p/{$p->idPublicacion}/comentar", ['texto' => 'Qué buena'])->assertRedirect();
        $this->withSession($sesionIker)->get("/p/{$p->idPublicacion}")->assertOk()->assertSee('Qué buena')->assertSee('Surf en Muskiz');

        $this->assertEquals(2, \App\Models\Notificacion::where('idUsuario', $ane->idUsuario)->count());
    }

    public function test_chat_privado_y_grupo_maximo_15()
    {
        $ane = $this->usuario('ane');
        $iker = $this->usuario('iker');
        $sesion = ['idUsuario' => $ane->idUsuario];

        $this->withSession($sesion)->post('/mensajes/con/iker')->assertRedirect();
        $chat = $ane->chats()->first();
        $this->withSession($sesion)->post("/mensajes/{$chat->idChat}/enviar", ['texto' => 'Kaixo'])->assertRedirect();
        $this->withSession(['idUsuario' => $iker->idUsuario])->get("/mensajes/{$chat->idChat}")->assertOk()->assertSee('Kaixo');
        $this->assertTrue((bool) \App\Models\Mensaje::first()->leido);

        $ids = [];
        for ($i = 0; $i < 15; $i++) {
            $ids[] = $this->usuario("u$i")->idUsuario;
        }
        $this->withSession($sesion)->post('/mensajes/grupo', ['nombreGrupo' => 'Cuadrilla', 'miembros' => $ids])
            ->assertSessionHasErrors('miembros');
        $this->withSession($sesion)->post('/mensajes/grupo', ['nombreGrupo' => 'Cuadrilla', 'miembros' => array_slice($ids, 0, 14)])
            ->assertSessionHasNoErrors();
    }

    public function test_cuenta_privada_y_admin()
    {
        $ane = $this->usuario('ane');
        $maialen = $this->usuario('maialen');
        $maialen->privacidad = 'privada';
        $maialen->save();
        $admin = $this->usuario('admin', 'admin');

        $this->withSession(['idUsuario' => $ane->idUsuario])->post('/u/maialen/seguir');
        $this->assertEquals('pendiente', $ane->estadoSeguimiento($maialen));
        $this->withSession(['idUsuario' => $maialen->idUsuario])
            ->post("/solicitudes/{$ane->idUsuario}", ['accion' => 'aceptar']);
        $this->assertEquals('aceptado', $ane->estadoSeguimiento($maialen));

        $this->withSession(['idUsuario' => $ane->idUsuario])->get('/admin')->assertForbidden();
        $this->withSession(['idUsuario' => $admin->idUsuario])->get('/admin')->assertOk()->assertSee('Administración');
    }
}
