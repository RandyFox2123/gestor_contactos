<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Models\User; 
use Illuminate\Support\Facades\Hash; 

class usuario_controller extends Controller
{
    public function mostrar_formulario_login(){
     return view('usuarios.login');   
    }

    public function intentar_login(Request $request)
    {
        $datos_validos = $request->validate([
            'correo_electronico' => ['required', 'email'],
            'clave_acceso' => ['required']
        ]);

        $credenciales = [
            'email' => $datos_validos['correo_electronico'],
            'password' => $datos_validos['clave_acceso']
        ];

        if (Auth::attempt($credenciales))
        {
            $request->session()->regenerate();
            return redirect()->intended('panel_contactos');
        }

        return back()->withErrors([
            'correo_electronico' => 'El correo o la contraseña no son correctos.'
        ])->onlyInput('correo_electronico');
    }

    public function cerrar_sesion_usuario(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('index');
    }


    public function mostrar_formulario_registro_usuario(){
     return view('usuarios.crear_usuario');   
    }

    public function crear_usuario(Request $request){

        $datos_validos = Validator::make($request->all(), [
            'nombre_usuario' => ['required', 'string', 'max:255'],
            'correo_electronico' => ['required', 'email', 'max:255', 'unique:users,email'],
            'clave_acceso' => ['required', 'confirmed', 'min:6'],
        ]);

        if ($datos_validos->fails()) {
            return back()
                ->withErrors($datos_validos)
                ->withInput();
        }

        $datos_validos = $datos_validos->validated();

        $usuario_nuevo = new User();
        $usuario_nuevo->name = $datos_validos['nombre_usuario'];
        $usuario_nuevo->email = $datos_validos['correo_electronico'];
        $usuario_nuevo->password = Hash::make($datos_validos['clave_acceso']);
        $usuario_nuevo->save();
        return view('index');
    }

}
