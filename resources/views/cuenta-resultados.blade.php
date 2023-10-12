<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <h1>HOLA</h1>
    {{ $codigo_sage }}


    @php
        $movimientos = \DB::connection('sqlsrv_sage')
            ->table('VIS_AnaMov_CobrosPagos')
            ->where('CodigoProyecto', '0000000018')
            ->where('CodigoEmpresa', '1')
            ->orderBy('AnaCodigoCuenta', 'desc')
            ->orderBy('FechaAsiento', 'desc')
            ->get();
    @endphp
    {{ $movimientos }}
</body>

</html>
