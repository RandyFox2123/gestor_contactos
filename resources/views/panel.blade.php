@extends('layouts.base2')

@section('titulo_cabeza', 'Panel Principal')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">
@endsection
    
@section('contenido_principal')
<main>
    <form action="{{ route('panel_contactos') }}" method="GET" class="filtros">
        <input type="text" name="buscar" class="campo_filtro" placeholder="Nombre o apellido" value="{{ request('buscar') }}">
        <select name="tipo" class="campo_filtro">
            <option value="">Todos los tipos</option>
            @foreach($tipos as $tipo)
                <option value="{{ $tipo->id_tipo_contacto }}" {{ request('tipo') == $tipo->id_tipo_contacto ? 'selected' : '' }}>
                    {{ $tipo->desc_tipo_contacto }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="btn_filtro">BUSCAR</button>
    </form>

    <div class="paleta_contactos">
        <h1 class="titulo_principal_contactos">Listado de contactos disponibles</h1>
        @forelse($contactos as $contacto)

        <div class="contenedor_contacto">

            <div class="cont_acciones">
                <a href="{{ route('consultar_contacto', $contacto->id_contacto) }}" class="btn_ver">Ver</a>
                    <a href="{{ route('editar_contacto', $contacto->id_contacto) }}" class="btn_editar">Editar</a>

                    <form action="{{ route('eliminar_contacto', $contacto->id_contacto) }}" method="POST" style="display:inline">
                        @csrf @method('DELETE')
                        <button type="submit" onclick="return confirm('Seguro?')" class="btn_borrar">Eliminar</button>
                    </form>
            </div>
                
            <span class="info_contacto"><span class="resaltado">Nombre: </span>{{ $contacto->nombre }}</span>
            
            <span class="info_contacto"><span class="resaltado">Apellido: </span>{{ $contacto->apellido }}</span>

            <span class="info_contacto"><span class="resaltado">Numero: </span>{{ $contacto->telefono1 }}</span>

            <span class="info_contacto"><span class="resaltado">Categoria: </span>{{ $contacto->tipo_contacto->desc_tipo_contacto }}</span>
        </div>

        @empty
            <span>No se encontraron contactos</span>
        @endforelse
    </div>


    @if($contactos->hasPages())
    <div class="paginacion">
        <div class="paginacion-info mb-3 text-sm text-gray-700">
            Mostrando {{ $contactos->firstItem() }} - {{ $contactos->lastItem() }} 
            de {{ number_format($contactos->total()) }} contactos
        </div>
    
        <div class="paginacion-navegacion flex items-center justify-center space-x-2">
            {{-- Anterior --}}
            @if($contactos->onFirstPage())
                <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg font-medium">Anterior</span>
            @else
                <a href="{{ $contactos->previousPageUrl() }}" 
                class="px-4 py-2 bg-blue-500 text-white rounded-lg font-medium hover:bg-blue-600 transition-colors">
                Anterior
                </a>
            @endif
        
            {{-- Páginas --}}
            @foreach($contactos->getUrlRange(1, $contactos->lastPage()) as $page => $url)
                @if($page == $contactos->currentPage())
                    <span class="px-4 py-2 bg-green-500 text-white rounded-lg font-bold">
                        {{ $page }}
                    </span>
                @else
                    <a href="{{ $url }}" class="px-4 py-2 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium transition-colors">
                        {{ $page }}
                    </a>
                @endif
            @endforeach
        
            {{-- Siguiente --}}
            @if($contactos->hasMorePages())
                <a href="{{ $contactos->nextPageUrl() }}" 
                class="px-4 py-2 bg-blue-500 text-white rounded-lg font-medium hover:bg-blue-600 transition-colors">
                    Siguiente
                </a>
            @else
                <span class="px-4 py-2 bg-gray-200 text-gray-500 rounded-lg font-medium">Siguiente</span>
            @endif
        </div>
    </div>
    @endif

</main>
@endsection
