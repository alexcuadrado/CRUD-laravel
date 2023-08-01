<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Món Clínic Barcelona - Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

<body>
    <div class="row container">
        <div class="col-1" style="width: 6.55555555333%"></div>
        <div class="col-1 caja">
            <button onclick="window.location='{{ route('proyectos.create') }}'" class="crear-proyecto-button">
                Crear proyecto
            </button>
        </div>
        <div class="col-1" style="width: 3.55555555333%"></div>
        <div class="col-9 caja">
            <h1>Entrada y status de proyectos</h1>
            <div class="contenido">
                <link href="https://unpkg.com/bootstrap-table@1.22.1/dist/bootstrap-table.min.css" rel="stylesheet">
                <script src="https://unpkg.com/tableexport.jquery.plugin/tableExport.min.js"></script>
                <script src="https://unpkg.com/bootstrap-table@1.22.1/dist/bootstrap-table.min.js"></script>
                <script src="https://unpkg.com/bootstrap-table@1.22.1/dist/bootstrap-table-locale-all.min.js"></script>
                <script src="https://unpkg.com/bootstrap-table@1.22.1/dist/extensions/export/bootstrap-table-export.min.js"></script>
                <script src="https://unpkg.com/bootstrap-table@1.22.1/dist/extensions/filter-control/bootstrap-table-filter-control.min.js"></script>
                <style>
                    .select,
                    #locale {
                        width: 100%;
                    }

                    .like {
                        margin-right: 10px;
                    }

                    .fixed-table-container {
                        height: 90ch;
                    }
                </style>
                <table id="table" data-toggle="table" data-search="true" data-show-toggle="true" data-show-fullscreen="true"
                    data-show-columns="true" data-show-columns-toggle-all="true" data-show-export="true" data-show-pagination-switch="true"
                    data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, all]" data-show-footer="true"
                    data-filter-control="true" data-show-search-clear-button="true">
                    <thead>
                        <tr class="tr-class-1">
                            <th data-field="dades" colspan="11" data-halign="center">Dades Món Clínic</th>
                        </tr>

                        <tr class="tr-class-2">
                            <th data-field="codi_sage">Sage</th>
                            <th data-field="descripcio_projecte">Descripció del projecte</th>
                            <th data-field="estat" data-filter-control="select">Estat</th>
                            <th data-field="departament" data-filter-control="select">Departament</th>
                            <th data-field="nom_client">Nom del client</th>
                            <th data-field="nom_titular">Nom</th>
                            <th data-field="gestor_projecte" data-filter-control="select">Gestor</th>
                            <th data-field="data_prev_inici" data-filter-control="datepicker" data-sortable="true">Data inici</th>
                            <th data-field="data_prev_finalitzacio" data-filter-control="datepicker" data-sortable="true">Data finalització</th>
                            <th>Editar</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($proyectos as $key => $proyecto)
                            <tr>
                                <td>{{ $proyecto['codigo_sage'] }}</td>
                                <td>{{ $proyecto['descripcion_proyecto'] }}</td>
                                <td>{{ $proyecto['estado']['estado'] ?? $proyecto['estado'] }}</td>
                                <td>{{ $proyecto['departamento']['departamento'] ?? $proyecto['departamento'] }}</td>
                                <td>{{ $proyecto['nombre_cliente'] }}</td>
                                <td>{{ $proyecto['nombre_titular'] }}</td>
                                <td>{{ $proyecto['gestor_proyecto'] }}</td>
                                <td>{{ $proyecto['inicio_proyecto'] ? date('d-m-Y', strtotime($proyecto['inicio_proyecto'])) : null }}</td>
                                <td>{{ $proyecto['fin_proyecto'] ? date('d-m-Y', strtotime($proyecto['fin_proyecto'])) : null}}</td>
                                <td>
                                    <a href="{{ route('proyectos.edit', $proyecto->id) }}">
                                        ✏️
                                    </a>
                                </td>
                                <td>
                                    <form action="{{ route('proyectos.destroy', $proyecto['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button style="border: none; background: none;">🗑️</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <script>
                    $('#table').bootstrapTable('destroy').bootstrapTable({
                        locale: 'es-ES',
                    })
                </script>
            </div>
        </div>
        <div class="col-1" style="width: 6.55555555333%"></div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>

<style type="text/css">
    .bootstrap-table-filter-control-estat {
        position: absolute;
        top: 0;
        left: 0;
        width: 20% !important;
    }

    .bootstrap-table-filter-control-departament {
        position: absolute;
        top: 0;
        left: 20%;
        width: 20% !important;
    }

    .bootstrap-table-filter-control-gestor_projecte {
        position: absolute;
        top: 0;
        left: 40%;
        width: 20% !important;
    }

    .bootstrap-table-filter-control-data_prev_inici {
        position: absolute;
        top: 0;
        left: 60%;
        width: 20% !important;
    }

    .bootstrap-table-filter-control-data_prev_finalitzacio {
        position: absolute;
        top: 0;
        left: 80%;
        width: 20% !important;
    }

    .crear-proyecto-button {
        font-family: "Roboto", sans-serif;
        text-transform: uppercase;
        outline: 0;
        background: #4CAF50;
        width: 100%;
        border: 0;
        padding: 5px;
        color: #FFFFFF;
        font-size: 14px;
        -webkit-transition: all 0.3 ease;
        transition: all 0.3 ease;
        cursor: pointer;
        margin-top: 10px;
        border-radius: 20px;
    }

    .crear-proyecto-button:hover,
    .crear-proyecto-button:active,
    .crear-proyecto-button:focus {
        background: #43A047;
    }

    .col-9 h1 {
        display: inline-block;
        margin-right: 10px;
        font-size: 2em;
        text-align: center;
    }
</style>
