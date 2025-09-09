<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Calculadora;
use Dompdf\Dompdf;
use Symfony\Component\Mailer\Transport;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mime\Email;


class TallerController extends Controller
{
    public function index() 
    {
        return view('home') ;
    }

    // 1. Calcular promedio de salarios por departamento
    public function empleados()
    {
        $empleados = [
            ['nombre' => 'Ana', 'salario' => 2500, 'departamento' => 'Ventas'],
            ['nombre' => 'Luis', 'salario' => 3000, 'departamento' => 'Ventas'],
            ['nombre' => 'Marta', 'salario' => 2800, 'departamento' => 'IT'],
            ['nombre' => 'Carlos', 'salario' => 3500, 'departamento' => 'IT'],
        ];

        // a) Promedio de salarios por departamento
        $promedios = collect($empleados)->groupBy('departamento')->map(function ($items) {
            return $items->avg('salario');
        });

        // b) Departamento con salario promedio más alto
        $maxDept = $promedios->sortDesc()->keys()->first();

        // c) Empleados que ganan por encima del promedio de su depto
        $sobrePromedio = collect($empleados)->filter(function ($empleado) use ($promedios) {
            return $empleado['salario'] > $promedios[$empleado['departamento']];
        });

        return response()->json([
            'promedios' => $promedios,
            'maxDept' => $maxDept,
            'sobrePromedio' => $sobrePromedio->values(),
        ]);
    }

public function matematicas(Request $request)
{
    $calc = new Calculadora();

    $resultadoInteres = null;
    $resultadoSalario = null;

    if ($request->filled(['capital','tasa','periodos'])) {
        $resultadoInteres = $calc->interesCompuesto(
            $request->capital,
            $request->tasa,
            $request->periodos
        );
    }

    if ($request->filled('salario')) {
        $resultadoSalario = $calc->salarioNeto($request->salario);
    }

    return view('matematicas', compact('resultadoInteres','resultadoSalario'));
}

public function exportarPDF()
{
    $dompdf = new Dompdf();
    $html = "<h1>Reporte Taller</h1><p>Generado con DomPDF en Laravel 🚀</p>";
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    return $dompdf->stream("reporte.pdf");
}


public function enviarCorreo()
{
    $transport = Transport::fromDsn('smtp://usuario:password@mailtrap.io:2525');
    $mailer = new Mailer($transport);

    $email = (new Email())
        ->from('taller@example.com')
        ->to('destino@example.com')
        ->subject('Prueba de correo en Laravel')
        ->text('Este es un correo enviado con Symfony Mailer desde Laravel 🚀');

    $mailer->send($email);

    return "Correo enviado correctamente ✅";
}

public function ventas()
{
    $ventas = [
        ['id'=>1,'cliente'=>'Juan','producto'=>'Laptop','cantidad'=>2,'precio'=>2000,'fecha'=>'2025-09-01'],
        ['id'=>2,'cliente'=>'Ana','producto'=>'Mouse','cantidad'=>5,'precio'=>50,'fecha'=>'2025-09-02'],
        ['id'=>3,'cliente'=>'Luis','producto'=>'Laptop','cantidad'=>1,'precio'=>2000,'fecha'=>'2025-09-03'],
    ];

    $totalVentas = count($ventas);

    $mejorCliente = collect($ventas)->groupBy('cliente')->map(function($c){
        return $c->sum(fn($v)=>$v['cantidad']*$v['precio']);
    })->sortDesc()->keys()->first();

    $productoTop = collect($ventas)->groupBy('producto')->map->sum('cantidad')->sortDesc()->keys()->first();

    return view('ventas', compact('ventas','totalVentas','mejorCliente','productoTop'));
}

}


