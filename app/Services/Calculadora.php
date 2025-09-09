<?php

namespace App\Services;

class Calculadora
{
    // Interés compuesto: A = P * (1 + r)^t
    public function interesCompuesto($capital, $tasa, $periodos)
    {
        return $capital * pow((1 + $tasa), $periodos);
    }

    // Salario neto en Colombia (descuentos aproximados: 8% salud + 12% pensión)
    public function salarioNeto($bruto)
    {
        $salud = $bruto * 0.08;
        $pension = $bruto * 0.12;
        return $bruto - ($salud + $pension);
    }
}
