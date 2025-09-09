@extends('layout')

@section('content')
    <h2>Métodos Matemáticos</h2>

    <div class="row">
        <div class="col-md-6">
            <h4>Calcular Interés Compuesto</h4>
            <form method="GET" action="{{ url('/matematicas') }}">
                <div class="mb-2">
                    <label>Capital:</label>
                    <input type="number" name="capital" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Tasa (ej: 0.05 = 5%):</label>
                    <input type="number" step="0.01" name="tasa" class="form-control" required>
                </div>
                <div class="mb-2">
                    <label>Periodos:</label>
                    <input type="number" name="periodos" class="form-control" required>
                </div>
                <button class="btn btn-primary">Calcular</button>
            </form>

            @if($resultadoInteres)
                <div class="alert alert-success mt-2">
                    Resultado: ${{ number_format($resultadoInteres,0) }}
                </div>
            @endif
        </div>

        <div class="col-md-6">
            <h4>Calcular Salario Neto</h4>
            <form method="GET" action="{{ url('/matematicas') }}">
                <div class="mb-2">
                    <label>Salario Bruto:</label>
                    <input type="number" name="salario" class="form-control" required>
                </div>
                <button class="btn btn-primary">Calcular</button>
            </form>

            @if($resultadoSalario)
                <div class="alert alert-success mt-2">
                    Salario Neto: ${{ number_format($resultadoSalario,0) }}
                </div>
            @endif
        </div>
    </div>
@endsection
