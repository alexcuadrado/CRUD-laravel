<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Món Clínic Barcelona - Projectos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lista-proyectos-doctor.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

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
// TODO Reemplazar 'montagud@clinic.cat' por $userEmail
$userEmail = auth()->user()->email;

$sql = "SELECT * FROM VIS_MC_Proyectos_ED WHERE CodigoEmpresa = '1' AND (
          (ED_TipoProyecto = 'Secundario' AND ED_Propietario_Mail1 = 'montagud@clinic.cat') OR
          (ED_TipoProyecto = 'Primario' AND ED_ProyectoSecundario IN (
            SELECT CodigoProyecto FROM VIS_MC_Proyectos_ED
            WHERE CodigoEmpresa = '1' AND ED_TipoProyecto = 'Secundario' AND ED_Propietario_Mail1 = 'montagud@clinic.cat'
          ))
        ) ORDER BY ED_TipoProyecto DESC";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die('Error al ejecutar la consulta: ' . print_r(sqlsrv_errors(), true));
}

$proyectos = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $codigoProyecto = $row['CodigoProyecto'];
    $tipoProyecto = $row['ED_TipoProyecto'];
    $proyectoSecundario = $row['ED_ProyectoSecundario'];

    if ($tipoProyecto === 'Secundario') {
        $proyectos[$codigoProyecto] = [
            'detalles' => $row,
            'primarios' => [],
        ];
    } elseif ($tipoProyecto === 'Primario') {
        $proyectos[$proyectoSecundario]['primarios'][$codigoProyecto] = $row;
    }
}

//print("<pre>" . print_r($proyectos, true) . "</pre>");

sqlsrv_close($conn);
?>



<body>
    <div class="container">
        <div class="header row" style="margin: 0;">
            <div class="col-12 app-header">
                <div class="app-header-left">
                    <p class="app-name">Panel de proyectos</p>
                </div>
                <div class="app-header-right">
                    <button class="mode-switch" title="Switch Theme">
                        <svg class="moon" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            width="24" height="24" viewBox="0 0 24 24">
                            <defs></defs>
                            <path d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z"></path>
                        </svg>
                    </button>
                    <button class="notification-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-bell">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div class="projects row">
            <div class="col-0 col-sm-0 col-md-1 col-lg-1 col-xl-1 col-xxl-1 app-sidebar">
                <a href="" class="app-sidebar-link active">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                </a>
                <a href="" class="app-sidebar-link">
                    <svg class="link-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </a>
                <a href="" class="app-sidebar-link">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-calendar">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                </a>
                <a href="" class="app-sidebar-link">
                    <svg class="link-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                        <defs></defs>
                        <circle cx="12" cy="12" r="3"></circle>
                        <path
                            d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 010 2.83 2 2 0 01-2.83 0l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 01-2 2 2 2 0 01-2-2v-.09A1.65 1.65 0 009 19.4a1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 01-2.83 0 2 2 0 010-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 01-2-2 2 2 0 012-2h.09A1.65 1.65 0 004.6 9a1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 010-2.83 2 2 0 012.83 0l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 012-2 2 2 0 012 2v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 012.83 0 2 2 0 010 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 012 2 2 2 0 01-2 2h-.09a1.65 1.65 0 00-1.51 1z">
                        </path>
                    </svg>
                </a>
            </div>
            <div class="col-12 col-sm-12 col-md-11 col-lg-11 col-xl-11 col-xxl-11 caja">
                <div class="contenido">
                    <div class="projects-section-header">
                        <p>Proyectos secundarios</p>
                    </div>
                    <div class="row" id="proyectos-secundarios" style="padding-bottom: 14px;">
                        <?php foreach ($proyectos as $proyectoSecundarioId => $proyectoSecundario) : ?>
                        <div class="col-4 proyecto-secundario" id="secundario-<?php echo $proyectoSecundarioId; ?>">
                            <div class="project-box" style="background-color: #fee4cb; border-radius: 30px;padding: 16px;">
                                <div class="project-box-header">
                                </div>
                                <div class="project-box-content-header">
                                    <p class="box-content-header"><?php echo $proyectoSecundario['detalles']['Proyecto']; ?></p>
                                    <p class="box-content-subheader"><?php echo $proyectoSecundarioId; ?></p>
                                </div>
                                <div class="project-box-footer">
                                    <div class="nota" style="color: #ff942e;">
                                        Cerrado
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <?php foreach ($proyectos as $proyectoSecundarioId => $proyectoSecundario) : ?>
                    <div class="row proyectos-primarios" id="primarios-<?php echo $proyectoSecundarioId; ?>" style="display: none;">
                        <div class="projects-section-header">
                            <p>Proyectos primarios</p>
                        </div>
                        <?php foreach ($proyectoSecundario['primarios'] as $proyectoPrimarioId => $proyectoPrimario) : ?>
                        <div class="col-4" style="padding: 7.5px; cursor: pointer;"
                            onclick="location.href='{{ route('movimientos.show', $proyectoPrimarioId) }}';"
                        >
                            <div class="project-box" style="background-color: #DBF6FD; border-radius: 30px;padding: 16px;">
                                <div class="project-box-header">
                                </div>
                                <div class="project-box-content-header">
                                    <p class="box-content-header"><?php echo $proyectoPrimario['Proyecto']; ?></p>
                                    <p class="box-content-subheader"><?php echo $proyectoPrimarioId; ?></p>
                                </div>
                                <div class="project-box-footer">
                                    <div class="nota" style="color: #096c86;">
                                        Cerrado
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endforeach; ?>
                </div>

                <script>
                    // Obtén una referencia a todos los elementos con clase "proyecto-secundario"
                    const proyectosSecundarios = document.querySelectorAll(".proyecto-secundario");

                    // Agrega un event listener para el click en cada elemento de proyecto secundario
                    proyectosSecundarios.forEach(function(proyectoSecundario) {
                        proyectoSecundario.addEventListener("click", function() {
                            // Oculta todos los elementos con clase "proyectos-primarios"
                            const proyectosPrimarios = document.querySelectorAll(".proyectos-primarios");
                            proyectosPrimarios.forEach(function(proyectoPrimario) {
                                proyectoPrimario.style.display = "none";
                            });

                            // Muestra el elemento de proyectos primarios correspondiente al proyecto secundario seleccionado
                            const proyectoSecundarioId = proyectoSecundario.id.replace("secundario-", "");
                            const proyectosPrimariosRelacionados = document.getElementById("primarios-" + proyectoSecundarioId);
                            proyectosPrimariosRelacionados.style.display = "flex";
                        });
                    });
                </script>


                <style type="text/css">
                    .projects-section-header {
                        display: flex;
                        justify-content: space-between;
                        align-items: center;
                        margin-bottom: 24px;
                        margin-top: 12px;
                        color: #1f1c2e;
                    }

                    .projects-section-header p {
                        font-size: 24px;
                        line-height: 32px;
                        font-weight: 700;
                        opacity: 0.9;
                        margin: 0;
                        color: #1f1c2e;
                    }

                    .projects-section-header .time {
                        font-size: 20px;
                    }

                    .project-box-content-header {
                        text-align: center;
                        margin-bottom: 16px;
                    }

                    .project-box-content-header p {
                        margin: 0;
                    }

                    .box-content-header {
                        font-size: 16px;
                        line-height: 24px;
                        font-weight: 700;
                    }

                    .box-content-subheader {
                        font-size: 14px;
                        line-height: 24px;
                    }

                    .project-box-header {
                        display: flex;
                        align-items: center;
                        justify-content: space-between;
                        margin-bottom: 16px;
                        color: #1f1c2e;
                    }

                    .project-box-footer {
                        display: flex;
                        justify-content: space-between;
                        padding-top: 16px;
                        position: relative;
                    }

                    .project-box-footer:after {
                        content: "";
                        position: absolute;
                        background-color: rgba(255, 255, 255, 0.6);
                        width: calc(100% + 32px);
                        top: 0;
                        left: -16px;
                        height: 1px;
                    }

                    .nota {
                        background-color: rgba(255, 255, 255, 0.6);
                        font-size: 12px;
                        border-radius: 20px;
                        flex-shrink: 0;
                        padding: 6px 16px;
                        font-weight: 700;
                    }
                </style>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>
