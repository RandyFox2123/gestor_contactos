@extends('layouts.base')

@section('titulo_cabeza', 'Acceso al sistema')

@section('css')
<link rel="stylesheet" href="{{ asset('css/perfiles.css') }}">
@endsection

@section('contenido_principal')
<main>
    <form method="POST" action="{{ route('login') }}" class="login_tarjeta">
        @csrf 

        <img src="{{ asset('img/ingreso_al_sistema.webp') }}" alt="Icono del login" class="icono_login">

        @if ($errors->any())
            <div class="mensaje_error">
                <p class="text_error">{{ $errors->first() }}</p>
            </div>
        @endif

        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Usuario:</p>
            <div class="contenedor_campo2">
                <input type="text" name="correo_electronico" placeholder="Nombre de usuario..." class="campo_form_login" title="Introduce tu nombre de usuario" minlength="3" maxlength="25" required>
            </div>
        </div>


        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Contraseña:</p>
            <div class="contenedor_campo2">
                <input type="password" name="clave_acceso" placeholder="Contraseña de tu usuario..." class="campo_form_login" id="campo_contrasena" required>
                <span class="ojo_campo_contrasena" onclick="funcion_ojo()">👁️</span>
            </div>
        </div>

        <div class="caja_botones">
            <button type="submit" class="boton_ingresar">Entrar</button>
            <a href="{{ route('index') }}" class="boton_volver">Volver</a>
        </div>

    </form>
</main>

<script src="{{ asset('js/complementos_login.js') }}"></script>
@endsection
