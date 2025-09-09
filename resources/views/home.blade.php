@extends('layout')

@section('content')
    <div class="list-group">
        <a href="{{ url('/empleados') }}" class="list-group-item list-group-item-action">
            Ver empleados y salarios
        </a>
        <a href="{{ url('/ventas') }}" class="list-group-item list-group-item-action">
            Ver ventas y cálculos
        </a>
        <a href="{{ url('/matematicas') }}" class="list-group-item list-group-item-action">
            Ver cálculos matemáticos
        </a>
        <a href="{{ url('/exportar-pdf') }}" class="list-group-item list-group-item-action">
            Exportar reporte en PDF
        </a>
        <a href="{{ url('/enviar-correo') }}" class="list-group-item list-group-item-action">
            Enviar correo de prueba
        </a>
    </div>
@endsection
