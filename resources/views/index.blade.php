
@extends('layouts.base')

@section('titulo_cabeza', 'Bienvenido')


@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection
    

@section('contenido_principal')

<main class="tarjeton_index">
    <img src="{{ asset('img/ico_contactos.webp') }}" alt="Icono del login" class="icono">
    <h1 class="titulo1">Bienvenido al gestor de contactos</h1>
    <p class="texto1">
        Aca prodras gesitonar tus contactos, crearlos, borrarlos, editarlos, consultar
        informacion mas detallada sobre tus contactos, ademas podras usar categorias
        para diferenciar tus contactos.
    </p>

    <div class="contenedor_botones">
        <a href="{{ route('login') }}" class="bt1">Acceder</a>
        <a href="{{ route('registro') }}" class="bt2">Registrarse</a>
    </div>
</main>
@endsection