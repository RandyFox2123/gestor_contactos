@extends('layouts.base2')

@section('titulo_cabeza', 'Ver contacto')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/edit_ver_crear.css') }}">
@endsection

@section('contenido_principal')
    <div class="formulario">
        <div class="contenedor_elements_form">
            <img src="{{ asset('img/ico_contactos.webp') }}" alt="Icono del contacto" class="icono">
            <h1 class="titulo_form">Ver contacto</h1>
        </div>

        <div class="contenedor_campos_form">
            <label>Nombre: </label>
            <input type="text" value="{{ $contacto->nombre }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Apellido: </label>
            <input type="text" value="{{ $contacto->apellido ?? '' }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Telefono principal: </label>
            <input type="text" value="{{ $contacto->telefono1 }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Telefono 2 (opcional): </label>
            <input type="text" value="{{ $contacto->telefono2 ?? '' }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Telefono 3 (opcional): </label>
            <input type="text" value="{{ $contacto->telefono3 ?? '' }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Tipo de contacto: </label>
            <input type="text" value="{{ $contacto->tipo_contacto->desc_tipo_contacto }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Correo: </label>
            <input type="email" value="{{ $contacto->correo ?? '' }}" readonly class="campo_form">
        </div>

        <div class="contenedor_campos_form">
            <label>Detalles: </label>
            <textarea readonly class="textarea_form" cols="30" rows="10">{{ $contacto->detalles ?? '' }}</textarea>
        </div>

        <div class="cont_botones">
            <a href="{{ route('panel_contactos') }}" class="boton1">Volver</a>
        </div>
    </div>
@endsection
