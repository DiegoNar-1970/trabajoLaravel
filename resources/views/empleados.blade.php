@extends('layout')

@section('content')
    <h2>Empleados</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Salario</th>
                <th>Departamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($empleados as $emp)
                <tr>
                    <td>{{ $emp['nombre'] }}</td>
                    <td>${{ number_format($emp['salario'], 0) }}</td>
                    <td>{{ $emp['departamento'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4>Promedios por departamento</h4>
    <ul>
        @foreach($promedios as $dep => $prom)
            <li>{{ $dep }}: ${{ number_format($prom, 0) }}</li>
        @endforeach
    </ul>

    <p><strong>Departamento con mejor promedio:</strong> {{ $maxDept }}</p>

    <h4>Empleados sobre el promedio</h4>
    <ul>
        @foreach($sobrePromedio as $emp)
            <li>{{ $emp['nombre'] }} ({{ $emp['departamento'] }})</li>
        @endforeach
    </ul>
@endsection
