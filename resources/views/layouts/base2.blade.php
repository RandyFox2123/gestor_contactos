<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">
    @yield('css')
    <title>@yield('titulo_cabeza', '?')</title>
</head>

<body>
    <header class="header_base2">
        <div class="caja_contenido1_base2">
            
            <h1 class="titulo_principal_header_base2">Gestor de contactos</h1>
            <span class="texto_nombre_usuario">En linea: {{ auth()->user()->name }}</span>
        </div>
        
        

        <nav class="navegacion_base2">
            <a href="{{route('panel_contactos')}}" class="link_header_navegacion_base2">Home</a>
            <a href="{{route('crear_contacto')}}" class="link_header_navegacion_base2">Nuevo contacto</a>
            <a href="{{route('index')}}" class="link_header_navegacion_base2">Salir</a>
        </nav>
    </header>
    <main>
        @yield('contenido_principal', '?')
    </main>    
</body>
</html>