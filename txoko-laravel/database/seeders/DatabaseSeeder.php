<?php

namespace Database\Seeders;

use App\Models\Comentario;
use App\Models\Publicacion;
use App\Models\Usuario;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = $this->crear('admin', 'admin@txoko.test', 'admin', 'Administración de Txoko');
        $ane = $this->crear('ane', 'ane@txoko.test', 'usuario', 'Surf, libros y mi cuadrilla de Muskiz.');
        $iker = $this->crear('iker', 'iker@txoko.test', 'usuario', '4º de ESO. Siempre con poca batería.');
        $this->crear('maialen', 'maialen@txoko.test', 'usuario', 'Dibujo y libros de arte.', 'privada');
        $this->crear('jon', 'jon@txoko.test', 'usuario', 'Profesor jubilado. Vendo libros en el Rastro.');

        DB::table('sigue')->insert([
            ['idSeguidor' => $ane->idUsuario, 'idSeguido' => $iker->idUsuario, 'estado' => 'aceptado'],
            ['idSeguidor' => $iker->idUsuario, 'idSeguido' => $ane->idUsuario, 'estado' => 'aceptado'],
        ]);

        $p1 = $this->publicar($iker, 'atardecer', 'Última sesión antes del frío', 'Muskiz');
        $p2 = $this->publicar($ane, 'noche', 'Noche de cuadrilla', 'Bilbao');
        $p3 = $this->publicar($ane, 'montanas', 'Domingo de monte', 'Gorbea');
        $this->publicar($iker, 'anillo', 'Mi nuevo dibujo', null);

        DB::table('etiquetas')->insert([
            ['idPublicacion' => $p1->idPublicacion, 'idUsuario' => $ane->idUsuario],
            ['idPublicacion' => $p2->idPublicacion, 'idUsuario' => $iker->idUsuario],
        ]);
        DB::table('likes')->insert([
            ['idUsuario' => $ane->idUsuario, 'idPublicacion' => $p1->idPublicacion],
            ['idUsuario' => $iker->idUsuario, 'idPublicacion' => $p2->idPublicacion],
            ['idUsuario' => $iker->idUsuario, 'idPublicacion' => $p3->idPublicacion],
        ]);
        Comentario::create(['texto' => 'Qué envidia, el sábado me apunto', 'idUsuario' => $ane->idUsuario, 'idPublicacion' => $p1->idPublicacion]);
        Comentario::create(['texto' => 'Brutal la foto', 'idUsuario' => $iker->idUsuario, 'idPublicacion' => $p3->idPublicacion]);
    }

    private function crear($username, $email, $rol, $bio, $privacidad = 'publica')
    {
        return Usuario::create([
            'username' => $username,
            'email' => $email,
            'passwordHash' => Hash::make('txoko1234'),
            'bio' => $bio,
            'privacidad' => $privacidad,
            'confirmado' => true,
            'rol' => $rol,
        ]);
    }

    private function publicar($usuario, $imagen, $pie, $ubicacion)
    {
        $ruta = "publicaciones/$imagen.svg";
        Storage::disk('public')->put($ruta, file_get_contents(__DIR__ . "/muestras/$imagen.svg"));

        return Publicacion::create([
            'imagenUrl' => $ruta,
            'pieFoto' => $pie,
            'ubicacion' => $ubicacion,
            'idUsuario' => $usuario->idUsuario,
        ]);
    }
}
