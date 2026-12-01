<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function acceso()
    {
        if (session('idUsuario')) {
            return redirect()->route('feed');
        }
        return view('auth.acceso');
    }

    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'username' => 'required|alpha_dash|min:3|max:50|unique:usuarios,username',
            'email' => 'required|email|unique:usuarios,email',
            'password' => 'required|min:8|confirmed',
        ], [
            'username.unique' => 'Ese nombre de usuario ya está cogido.',
            'username.alpha_dash' => 'Solo letras, números, guiones y guiones bajos.',
            'email.unique' => 'Ya existe una cuenta con ese correo.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $token = Str::random(40);

        Usuario::create([
            'username' => $datos['username'],
            'email' => $datos['email'],
            'passwordHash' => Hash::make($datos['password']),
            'tokenConfirmacion' => $token,
            'confirmado' => false,
        ]);

        $enlace = route('confirmar', $token);
        Mail::raw("Te damos la bienvenida a Txoko. Confirma tu cuenta aquí: $enlace", function ($m) use ($datos) {
            $m->to($datos['email'])->subject('Confirma tu cuenta de Txoko');
        });

        $mensaje = 'Cuenta creada. Revisa tu correo para confirmarla.';
        if (config('app.debug')) {
            $mensaje .= " (Modo desarrollo: $enlace)";
        }
        return redirect()->route('acceso')->with('ok', $mensaje);
    }

    public function confirmar($token)
    {
        $usuario = Usuario::where('tokenConfirmacion', $token)->first();

        if ($usuario) {
            $usuario->confirmado = true;
            $usuario->tokenConfirmacion = null;
            $usuario->save();
        }
        return view('auth.confirmado', ['correcto' => (bool) $usuario]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $usuario = Usuario::where('email', $request->email)->first();

        if (!$usuario || !Hash::check($request->password, $usuario->passwordHash)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Correo o contraseña incorrectos.']);
        }
        if (!$usuario->confirmado) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Tu cuenta no está confirmada (o ha sido bloqueada).']);
        }

        $request->session()->regenerate();
        session(['idUsuario' => $usuario->idUsuario]);
        return redirect()->route('feed');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('acceso');
    }
}
