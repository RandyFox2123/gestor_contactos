@extends('layouts.base')

@section('titulo_cabeza', 'Crear perfil')

@section('css')
<link rel="stylesheet" href="{{ asset('css/perfiles.css') }}">
@endsection

@section('contenido_principal')
<main class="cont_crear_perifl">

    <div class="cont_info1">
        <img src="{{ asset('img/ico_crear_perfil.webp')}}" alt="Icono del login" class="icono_crear_perfil">
        <p class="texto_ingresar">Nuevo perfil</p>
        <p class="texto_crear_perfil">
            Recuerda que este será el perfil con el que accederás a nuestro sistema, así que no lo pierdas, colócales una contraseña que puedas recordar con facilidad.
        </p>
    </div>

    <form action="{{ route('guardar_perfil') }}" method="post" class="crear_usuario_tarjeta">
        @csrf

        <p class="text_nuevo_usuario">Recolección de datos</p>
        
@if ($errors->any())
    <div class="mensaje_error">
        <ul class="text_error">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Usuario:</p>
            <div class="contenedor_campo2">
                <input type="text" name="nombre_usuario" placeholder="Nombre de usuario..." class="campo_form_login" minlength="3" maxlength="255" value="{{ old('nombre_usuario') }}" required>
            </div>
        </div>

        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Correo Electrónico:</p>
            <div class="contenedor_campo2">
                <input type="email" name="correo_electronico" placeholder="Email..." class="campo_form_login" maxlength="255" value="{{ old('correo_electronico') }}" required>
            </div>
        </div>

        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Contraseña:</p>
            <div class="contenedor_campo2">
                <input type="password" name="clave_acceso" placeholder="Contraseña..." class="campo_form_login" required>
            </div>
        </div>


        <div class="cont_campo_form_login">
            <p class="parrafo_campo">Repetir Contraseña:</p>
            <div class="contenedor_campo2">
                <input type="password" name="clave_acceso_confirmation" placeholder="Repetir contraseña..." class="campo_form_login" required>
            </div>
        </div>

        <div class="caja_botones2">
            <button type="submit" class="boton2">Guardar</button>
            <a href="{{ route('index') }}" class="boton1">Volver</a>
        </div>
    </form>

</main>
<script src="{{ asset('js/complementos_login.js') }}"></script>
@endsection
