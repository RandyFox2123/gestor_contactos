@extends('layouts.base2')

@section('titulo_cabeza', 'Editar contacto')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/edit_ver_crear.css') }}">
@endsection

@section('contenido_principal')
    <form action="{{ route('actualizar_contacto', $contacto->id_contacto) }}" method="POST" class="formulario">
        @csrf
        @method('PUT')
        <div class="contenedor_elements_form">
            <img src="{{ asset('img/ico_editar_contacto.webp') }}" alt="Icono del contacto" class="icono">
            <h1 class="titulo_form">Editar contacto</h1>
        </div>

        <div class="contenedor_campos_form">
            <label for="nombre">Nombre: </label>
            <input type="text" name="nombre" class="campo_form" value="{{ old('nombre', $contacto->nombre) }}" required>
        </div>

        <div class="contenedor_campos_form">
            <label for="apellido">Apellido: </label>
            <input type="text" name="apellido" class="campo_form" value="{{ old('apellido', $contacto->apellido) }}">
        </div>

        <div class="contenedor_campos_form">
            <label for="telefono1">Telefono principal: </label>
            <input type="number" name="telefono1" class="campo_form" value="{{ old('telefono1', $contacto->telefono1) }}" required>
        </div>

        <div class="contenedor_campos_form">
            <label for="telefono2">Telefono 2 (opcional): </label>
            <input type="number" name="telefono2" class="campo_form" value="{{ old('telefono2', $contacto->telefono2) }}">
        </div>

        <div class="contenedor_campos_form">
            <label for="telefono3">Telefono 3 (opcional): </label>
            <input type="number" name="telefono3" class="campo_form" value="{{ old('telefono3', $contacto->telefono3) }}">
        </div>

        <div class="contenedor_campos_form">
            <label for="fk_tipo_contacto">Tipo de contacto: </label>
            <select name="fk_tipo_contacto" id="fk_tipo_contacto" class="campo_form" required>
                <option value="">Selecciona un tipo</option>
                @foreach($tipos as $tipo)
                    <option value="{{ $tipo->id_tipo_contacto }}" {{ old('fk_tipo_contacto', $contacto->fk_tipo_contacto) == $tipo->id_tipo_contacto ? 'selected' : '' }}>
                        {{ $tipo->desc_tipo_contacto }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="contenedor_campos_form">
            <label for="correo">Correo: </label>
            <input type="email" name="correo" class="campo_form" value="{{ old('correo', $contacto->correo) }}">
        </div>

        <div class="contenedor_campos_form">
            <label for="detalles">Detalles: </label>
            <textarea name="detalles" id="detalles" cols="30" rows="10" class="textarea_form">{{ old('detalles', $contacto->detalles) }}</textarea>
        </div>

        <div class="cont_botones">
            <button type="submit" class="boton2">Actualizar</button>
            <a href="{{ route('panel_contactos') }}" class="boton1">Volver</a>
        </div>
    </form>
@endsection
