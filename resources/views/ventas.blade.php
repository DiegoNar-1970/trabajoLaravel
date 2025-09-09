@extends('layout')

@section('content')
    <h2>Ventas</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cliente</th>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ventas as $venta)
                <tr>
                    <td>{{ $venta['id'] }}</td>
                    <td>{{ $venta['cliente'] }}</td>
                    <td>{{ $venta['producto'] }}</td>
                    <td>{{ $venta['cantidad'] }}</td>
                    <td>${{ number_format($venta['precio'], 0) }}</td>
                    <td>{{ $venta['fecha'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Total de ventas: {{ $totalVentas }}</h4>
    <p><strong>Cliente con mayor gasto:</strong> {{ $mejorCliente }}</p>
    <p><strong>Producto más vendido:</strong> {{ $productoTop }}</p>
@endsection
