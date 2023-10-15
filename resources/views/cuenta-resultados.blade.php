<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Món Clínic Barcelona - Formulari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cuenta-resultados.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.1.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-alpha.6/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="survey row container" style="">
        <div class="col-0 col-sm-0 col-md-1 col-lg-1 col-xl-1 col-xxl-2">
        </div>
        <div class="col-12 col-sm-12 col-md-10 col-lg-10 col-xl-10 col-xxl-8 formulario">

            <div class="card-text" style="background-color: white; padding: 30px; box-shadow: 0 3px 15px rgba(51, 51, 51, 0.2)">
                <div class="row"style="margin: 10px;">
                    <style type="text/css">
                        .btn {
                            display: inline-block;
                            font-weight: 400;
                            line-height: 1.25;
                            text-align: center;
                            white-space: nowrap;
                            vertical-align: middle;
                            -webkit-user-select: none;
                            -moz-user-select: none;
                            -ms-user-select: none;
                            user-select: none;
                            border: 1px solid transparent;
                            padding: .5rem 1rem;
                            font-size: 1rem;
                            border-radius: .25rem;
                            -webkit-transition: all .2s ease-in-out;
                            -o-transition: all .2s ease-in-out;
                            transition: all .2s ease-in-out;
                        }

                        .btn:focus,
                        .btn:hover {
                            text-decoration: none;
                        }

                        .btn:focus {
                            outline: 0;
                            -webkit-box-shadow: 0 0 0 2px rgba(2, 117, 216, .25);
                            box-shadow: 0 0 0 2px rgba(2, 117, 216, .25);
                        }

                        .btn:disabled {
                            cursor: not-allowed;
                            opacity: .65;
                        }

                        .btn.active,
                        .btn:active {
                            background-image: none;
                        }

                        .example>.row {
                            margin-top: 2rem;
                            height: 5rem;
                            vertical-align: middle;
                            text-align: center;
                            border: 1px solid rgba(189, 193, 200, 0.5);
                        }

                        .example h6 {
                            font-weight: 700;
                            font-size: 0.65rem;
                            letter-spacing: 3.32px;
                            text-transform: uppercase;
                            color: #bdc1c8;
                            margin: 0;
                            line-height: 5rem;
                        }

                        .example .btn-toggle {
                            top: 50%;
                            transform: translateY(-50%);
                        }

                        .btn-toggle {
                            margin: 0 4rem;
                            padding: 0;
                            position: relative;
                            border: none;
                            height: 1.5rem;
                            width: 3rem;
                            border-radius: 1.5rem;
                            color: #6b7381;
                            background: #bdc1c8;
                        }

                        .btn-toggle:focus,
                        .btn-toggle:focus.active {
                            outline: none;
                        }

                        .btn-toggle:before,
                        .btn-toggle:after {
                            line-height: 1.5rem;
                            width: 4rem;
                            text-align: center;
                            font-weight: 600;
                            font-size: 0.75rem;
                            text-transform: uppercase;
                            letter-spacing: 2px;
                            position: absolute;
                            bottom: 0;
                            transition: opacity 0.25s;
                        }

                        .btn-toggle:before {
                            content: '';
                            left: -4rem;
                        }

                        .btn-toggle:after {
                            content: '';
                            right: -4rem;
                            opacity: 0.5;
                        }

                        .btn-toggle>.handle {
                            position: absolute;
                            top: 0.1875rem;
                            left: 0.1875rem;
                            width: 1.125rem;
                            height: 1.125rem;
                            border-radius: 1.125rem;
                            background: #fff;
                            transition: left 0.25s;
                        }

                        .btn-toggle.active {
                            transition: background-color 0.25s;
                        }

                        .btn-toggle.active>.handle {
                            left: 1.6875rem;
                            transition: left 0.25s;
                        }

                        .btn-toggle.active:before {
                            opacity: 0.5;
                        }

                        .btn-toggle.active:after {
                            opacity: 1;
                        }

                        .btn-toggle:before,
                        .btn-toggle:after {
                            color: #6b7381;
                        }

                        .btn-toggle.active {
                            background-color: #29b5a8;
                        }
                    </style>

                    <?php
                    $serverName = '213.27.250.77';
                    $connectionOptions = [
                        'Database' => 'sage',
                        'Uid' => env('DB_SQLSRV_USERNAME', ''),
                        'PWD' => env('DB_SQLSRV_PASSWORD', ''),
                        'TrustServerCertificate' => 'yes',
                        'CharacterSet' => 'UTF-8',
                    ];
                    
                    $conn = sqlsrv_connect($serverName, $connectionOptions);
                    
                    if ($conn === false) {
                        die(print_r(sqlsrv_errors(), true));
                    }
                    
                    $tabla_conversion = [
                        '621000001' => ['04 Serveis externs', '01 Arrendaments'],
                        '621000002' => ['04 Serveis externs', '01 Arrendaments'],
                        '622000001' => ['04 Serveis externs', '02 Manteniments'],
                        '622000002' => ['04 Serveis externs', '02 Manteniments'],
                        '622000003' => ['04 Serveis externs', '02 Manteniments'],
                        '622000004' => ['04 Serveis externs', '02 Manteniments'],
                        '622000005' => ['04 Serveis externs', '02 Manteniments'],
                        '623000001' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000002' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000003' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000004' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000005' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000006' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000007' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000008' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000009' => ['04 Serveis externs', '03 Serveis professionals'],
                        '625000001' => ['04 Serveis externs', '05 Assegurances'],
                        '625000002' => ['04 Serveis externs', '05 Assegurances'],
                        '625000003' => ['04 Serveis externs', '05 Assegurances'],
                        '625000004' => ['04 Serveis externs', '05 Assegurances'],
                        '625000005' => ['04 Serveis externs', '05 Assegurances'],
                        '625000006' => ['04 Serveis externs', '05 Assegurances'],
                        '626000001' => ['04 Serveis externs', '06 Serveis bancaris'],
                        '626000002' => ['04 Serveis externs', '06 Serveis bancaris'],
                        '626000003' => ['04 Serveis externs', '06 Serveis bancaris'],
                        '626000004' => ['04 Serveis externs', '06 Serveis bancaris'],
                        '627000000' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '627000001' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '627000002' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '627000003' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '629000001' => ['04 Serveis externs', '09 Varis'],
                        '629000002' => ['04 Serveis externs', '09 Varis'],
                        '629000003' => ['04 Serveis externs', '09 Varis'],
                        '629000004' => ['04 Serveis externs', '09 Varis'],
                        '629000005' => ['04 Serveis externs', '09 Varis'],
                        '629000006' => ['04 Serveis externs', '09 Varis'],
                        '629000007' => ['04 Serveis externs', '09 Varis'],
                        '629000008' => ['04 Serveis externs', '09 Varis'],
                        '629000009' => ['04 Serveis externs', '09 Varis'],
                        '629000010' => ['04 Serveis externs', '09 Varis'],
                        '629000011' => ['04 Serveis externs', '09 Varis'],
                        '629000012' => ['04 Serveis externs', '09 Varis'],
                        '629000013' => ['04 Serveis externs', '09 Varis'],
                        '629000014' => ['04 Serveis externs', '09 Varis'],
                        '629000015' => ['04 Serveis externs', '09 Varis'],
                        '629000017' => ['04 Serveis externs', '09 Varis'],
                        '631000000' => ['05 Altres despeses', '01 Tributs'],
                        '634000000' => ['05 Altres despeses', '04 Prorrata'],
                        '640000000' => ['03 Personal', '01 Sous i salaris'],
                        '640000001' => ['03 Personal', '01 Sous i salaris'],
                        '640000002' => ['03 Personal', '01 Sous i salaris'],
                        '640000003' => ['03 Personal', '01 Sous i salaris'],
                        '640000004' => ['03 Personal', '01 Sous i salaris'],
                        '640000005' => ['03 Personal', '01 Sous i salaris'],
                        '640100000' => ['03 Personal', '02 Pagues extres'],
                        '640100001' => ['03 Personal', '02 Pagues extres'],
                        '640100002' => ['03 Personal', '02 Pagues extres'],
                        '640100003' => ['03 Personal', '02 Pagues extres'],
                        '640100004' => ['03 Personal', '02 Pagues extres'],
                        '640100005' => ['03 Personal', '02 Pagues extres'],
                        '642000000' => ['03 Personal', '03 Seguretat Social'],
                        '642000001' => ['03 Personal', '03 Seguretat Social'],
                        '642000002' => ['03 Personal', '03 Seguretat Social'],
                        '642000003' => ['03 Personal', '03 Seguretat Social'],
                        '642000004' => ['03 Personal', '03 Seguretat Social'],
                        '642000005' => ['03 Personal', '03 Seguretat Social'],
                        '668000000' => ['06 Resultat financer', '02 Despesa financera'],
                        '680000000' => ['05 Altres despeses', '05 Amortitzacions'],
                        '681000000' => ['05 Altres despeses', '05 Amortitzacions'],
                        '705000001' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000002' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000003' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000005' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000006' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '728000000' => ['01 Ingressos', '04 Donacions'],
                        '768000000' => ['06 Resultat financer', '01 Ingressos financers'],
                        '778000000' => ['07 Resultat extraordinari', '01 Ingressos extraordinaris'],
                        '623000010' => ['04 Serveis externs', '03 Serveis professionals'],
                        '623000011' => ['04 Serveis externs', '03 Serveis professionals'],
                        '627000004' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '627000005' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '627000006' => ['04 Serveis externs', '07 Marketing i publicitat'],
                        '629000018' => ['04 Serveis externs', '09 Varis'],
                        '629000019' => ['04 Serveis externs', '09 Varis'],
                        '629000020' => ['04 Serveis externs', '09 Varis'],
                        '705000004' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000007' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000008' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000009' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705000010' => ['01 Ingressos', '01 Ingressos Prestacio serveis'],
                        '705100001' => ['01 Ingressos', '02 Ingressos Gestio FMCB'],
                        '705200001' => ['01 Ingressos', '03 Ingressos a projectes secundaris'],
                    ];
                    
                    //0000000018
                    
                    // if(isset($_GET['id'])){
                    //     $valor = $_GET['id'];
                    // } else {
                    //     $valor = '0000000019';
                    // }
                    
                    // dd($valor);
                    
                    $sql = "SELECT Asiento, AnaCodigoCuenta, Cuenta, Comentario, ImporteAsiento, Signo, ImporteDH, FechaAsiento, EjercicioFactura, serie, Factura, StatusBorrado FROM VIS_AnaMov_CobrosPagos WHERE CodigoProyecto LIKE '" . $valor . "' AND CodigoEmpresa LIKE '1' ORDER BY FechaAsiento DESC";
                    
                    $cabecera = "SELECT * FROM VIS_MC_Proyectos_ED WHERE CodigoEmpresa = '1' AND CodigoProyecto = '" . $valor . "'";
                    
                    $stmt_sql = sqlsrv_query($conn, $sql);
                    $stmt_cabecera = sqlsrv_query($conn, $cabecera);
                    
                    if ($stmt_sql === false) {
                        die('Error al ejecutar la consulta SQL: ' . print_r(sqlsrv_errors(), true));
                    }
                    
                    if ($stmt_cabecera === false) {
                        die('Error al ejecutar la consulta de cabecera: ' . print_r(sqlsrv_errors(), true));
                    }
                    
                    $agrupados = [];
                    $sumasTotales = ['ingresos' => 0, 'gastos' => 0];
                    
                    while ($row = sqlsrv_fetch_array($stmt_sql, SQLSRV_FETCH_ASSOC)) {
                        $signo = $row['AnaCodigoCuenta'] >= 700000000 ? 'ingresos' : 'gastos';
                    
                        $signo = '';
                        if ($row['AnaCodigoCuenta'] >= 700000000 && $row['AnaCodigoCuenta'] != 705100001 && $row['AnaCodigoCuenta'] != 705200001) {
                            $signo = 'ingresos';
                        } elseif ($row['AnaCodigoCuenta'] != 705100001 && $row['AnaCodigoCuenta'] != 705200001) {
                            $signo = 'gastos';
                        } else {
                            $signo = 'otros';
                        }
                    
                        $cuenta = $row['Cuenta'];
                        $AnaCodigoCuenta = $tabla_conversion[$row['AnaCodigoCuenta']][1];
                    
                        if ($signo != 'otros') {
                            if (!isset($agrupados[$signo][$AnaCodigoCuenta])) {
                                //$tabla_conversion[$grupo["AnaCodigoCuenta"]][0]
                    
                                //echo $AnaCodigoCuenta."<br>";
                                //echo $tabla_conversion[$AnaCodigoCuenta][0]."<br>";
                    
                                $agrupados[$signo][$AnaCodigoCuenta] = [
                                    'Agrupador' => $tabla_conversion[$row['AnaCodigoCuenta']][0],
                                    'Subagrupador' => $AnaCodigoCuenta,
                                    'cuenta' => $cuenta,
                                    'AnaCodigoCuenta' => $AnaCodigoCuenta,
                                    'importeTotal' => 0,
                                    'detalles' => [],
                                ];
                            }
                    
                            $importeDH = $row['ImporteDH'];
                            $agrupados[$signo][$AnaCodigoCuenta]['importeTotal'] += $importeDH;
                            $agrupados[$signo][$AnaCodigoCuenta]['detalles'][] = $row;
                    
                            $sumasTotales[$signo] += $importeDH;
                        }
                    }
                    
                    //print("<pre>".print_r($agrupados,true)."</pre></br></br></br>");
                    
                    while ($row_cabecera = sqlsrv_fetch_array($stmt_cabecera, SQLSRV_FETCH_ASSOC)) {
                        //print("<pre>".print_r($row_cabecera,true)."</pre></br></br></br>");
                    }
                    
                    sqlsrv_close($conn);
                    
                    ?>

                    <div class="col-sm-12">
                        <div class="row" style="text-align: center; justify-content: center;">
                            <div class="col-6">
                                <img src="{{ asset('img/Mon-Clinic-Logo-1.png') }}" alt="logo" style="width: min(30vw, 200px);">
                            </div>
                            <div class="col-6">
                                <img src="{{ asset('img/Aula-Clinic-Logo-1.png') }}" alt="logo" style="width: min(30vw, 200px);">
                            </div>
                        </div>
                        <div class="row" style="text-align: center; justify-content: center;">
                            <h2 style="font-size:1.5rem; padding-top: 10px;">NOMBRE DEL PROYECTO</h2>
                        </div>
                        <div class="row">
                            <div class="col-3">
                                <p>Titular</p>
                                <p>Codi de projecte secundari</p>
                                <p>Nom de projecte secundari</p>
                            </div>
                            <div class="col-3">
                                <p>-</p>
                                <p>-</p>
                                <p>-</p>
                            </div>
                            <div class="col-3">
                                <p>Codi de projecte primari</p>
                                <p>Nom de projecte primari</p>
                            </div>
                            <div class="col-3">
                                <p>-</p>
                                <p>-</p>
                            </div>
                        </div>
                        <button type="button" class="btn btn-toggle" data-toggle="button" aria-pressed="true" autocomplete="off" id="toggleButton">
                            <div class="handle"></div>
                        </button>
                    </div>

                </div>
                <div>



                    <table>
                        <col style="width:10%">
                        <col style="width:60%">
                        <col style="width:15%">
                        <col style="width:15%">
                        <style type="text/css">
                            table {
                                width: 100%;
                                margin: auto;
                                border-collapse: separate;
                                border-spacing: 0;
                            }

                            th,
                            td {
                                padding: 10px 10px;
                                border-left: 1px solid #E6EBF1;
                                border-right: 1px solid #E6EBF1;
                                background: #fff;
                                white-space: nowrap;
                                vertical-align: top;
                            }

                            .extra>td {
                                padding: 5px 25px;
                            }

                            .total>td {
                                border: 1px solid #E6EBF1;
                                background-color: #EDF2F7;
                            }
                        </style>
                        <thead>
                            <tr>
                                <th style="background-color: #EDF2F7; border-color: #EDF2F7;">Codi de compte</th>
                                <th style="background-color: #EDF2F7; border-color: #EDF2F7;">Resultat del projecte</th>
                                <th style="background-color: #EDF2F7; border-color: #EDF2F7;">Pressupost Inicial</th>
                                <th style="background-color: #EDF2F7; border-color: #EDF2F7; border-right: 0px">Tancament definitiu</th>
                            </tr>
                        </thead>
                        <?php foreach ($agrupados as $signo => $grupos): ?>
                        <?php echo $signo === 'ingresos'
                            ? '<tr>
                                    <td style="    font-size: 13px; text-transform: uppercase;     border-right: 0px;border-left: 0px"><strong>Ingresos del Projecte</strong></td>
                                    <td style="border-right: 0px; border-left: 0px;"></td>
                                    <td style="border-right: 0px; border-left: 0px"></td>
                                    <td style="border-left: 0px;border-right: 0px;"></td>
                                </tr>'
                            : '<tr>
                                    <td style="    font-size: 13px; text-transform: uppercase;     border-right: 0px;border-left: 0px"><strong>Despeses del Projecte</strong></td>
                                    <td style="border-right: 0px; border-left: 0px;"></td>
                                    <td style="border-right: 0px; border-left: 0px"></td>
                                    <td style="border-left: 0px;border-right: 0px;"></td>
                                </tr>'; ?>
                        <tbody>
                            <?php foreach ($grupos as $grupo): ?>
                            <tr onclick="toggleSibling(this)">
                                <td style="border-left: 0px;text-transform: uppercase; "><?php //echo htmlspecialchars($grupo["AnaCodigoCuenta"]);
                                
                                echo $grupo['Agrupador'];
                                
                                ?></td>
                                <td><?php //echo htmlspecialchars($grupo["cuenta"]);
                                echo $grupo['Subagrupador']; ?></td>
                                <td>0,00 €</td>
                                <td style="border-right: 0px"><?php echo number_format($grupo['importeTotal'], 2, ',', '.'); ?> €</td>
                            </tr>

                            <?php foreach (
                                        $grupo["detalles"]
                                        as $detalle
                                    ): ?>
                            <tr class="extra">
                                <td style="border-left: 0px"><?php echo $detalle['FechaAsiento']->format('d/m/Y'); ?></td>
                                <!-- <td style="text-align: left;"><?php echo htmlspecialchars($detalle['Comentario']); ?> <span style="float: right;"><?php echo $detalle['Factura']; ?></span></td> -->
                                <td style="text-align: left;">
                                    <?php echo htmlspecialchars($detalle['Comentario']); ?>

                                    <?php if (!empty($detalle["Factura"])): ?>
                                    <span style="float: right;">
                                        <?php if ($signo === "ingresos"): ?>
                                        <?php echo '<strong>COBRAT</strong>'; ?>
                                        <?php else: ?>
                                        <?php echo '<strong>PAGAT</strong>'; ?>
                                        <?php endif; ?>
                                    </span>
                                    <?php endif; ?>
                                </td>

                                <td>0,00 €</td>
                                <td style="border-right: 0px"><?php echo ($detalle['ImporteDH'] >= 0 ? '+ ' : '- ') . number_format(abs($detalle['ImporteDH']), 2, ',', '.'); ?> €</td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endforeach; ?>

                            <tr class="total">
                                <td></td>
                                <td style="text-align: right;"><strong>Total <?php echo $signo === 'ingresos' ? 'ingresos (A)' : 'despeses (B)'; ?></strong></td>
                                <td><strong>0,00 €</strong></td>
                                <td style="border-right: 0px;"><strong><?php echo number_format(abs($sumasTotales[$signo]), 2, ',', '.'); ?> €</strong></td>
                            </tr>

                        </tbody>
                        <?php endforeach; ?>
                        <tbody>
                            <tr style="background-color: #D6DCE4;">
                                <td style="border-left: 0px;"></td>
                                <td><strong>Marge Brut (A-B)</strong></td>
                                <td><strong>0,00 €</strong></strong></td>
                                <td style="border-right: 0px;"><strong><?php echo number_format(abs($sumasTotales['ingresos'] + $sumasTotales['gastos']), 2, ',', '.'); ?> €</strong></td>
                            </tr>
                        </tbody>
                        <tbody>
                            <tr>
                                <td style="border-left: 0px;"></td>
                                <td><strong>Despesa Gestió FMCB (C)</strong></td>
                                <td><strong>0,00 €</strong></strong></td>
                                <td style="border-right: 0px;"><strong>0,00 €</strong></td>
                            </tr>
                        </tbody>
                        <tbody>
                            <tr style="background-color: #92D050;">
                                <td style="border-left: 0px;"></td>
                                <td><strong>Saldo disponible projecte ((A-(B+C))</strong></td>
                                <td><strong>0,00</strong></strong></td>
                                <td style="border-right: 0px;"><strong>0,00</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-0 col-sm-0 col-md-1 col-lg-1 col-xl-1 col-xxl-2">
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const toggleButton = document.getElementById("toggleButton");
            const rows = document.querySelectorAll(".extra");

            // Estado inicial del botón (true si las filas están mostrándose, false si están ocultas)
            let areRowsVisible = true;

            toggleButton.addEventListener("click", function() {
                rows.forEach(row => {
                    if (!areRowsVisible) {
                        row.style.display = "none";
                    } else {
                        row.style.display = "table-row";
                    }
                });

                // Cambiar el estado del botón
                areRowsVisible = !areRowsVisible;
            });
        });
    </script>
</body>

</html>
<style type="text/css">
    .extra {
        display: none;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .extra {
        animation: fadeIn 0.5s;
        color: #919CAF;
        font-size: 12px;
    }
</style>
<script type="text/javascript">
    function toggleSibling(element) {
        var sibling = element.nextElementSibling;
        while (sibling && sibling.classList.contains('extra')) {
            sibling.style.display = (sibling.style.display === 'table-row') ? 'none' : 'table-row';
            sibling = sibling.nextElementSibling;
        }
    }
</script>
