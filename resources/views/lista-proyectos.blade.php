<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Món Clínic Barcelona - Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>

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
                <a href="{{ route('proyectos.create') }}" class="app-sidebar-link">
                    <svg class="link-icon" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" stroke="currentColor"
                        stroke-linecap="round" stroke-linejoin="round" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                </a>
            </div>
            <div class="col-12 col-sm-12 col-md-11 col-lg-11 col-xl-11 col-xxl-11 caja">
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
                        data-pagination="true" data-id-field="id" data-page-list="[10, 25, 50, 100, all]" data-show-footer="false"
                        data-filter-control="true" data-show-search-clear-button="true">
                        <thead>
                            <tr class="tr-class-1">
                                <th data-field="dades" colspan="11" data-halign="center">Dades Món Clínic</th>
                            </tr>

                            <tr class="tr-class-2">
                                <th data-field="codi_sage" data-sortable="true">Sage</th>
                                <th data-field="descripcio_projecte">Descripció del projecte</th>
                                <th data-field="estat" data-filter-control="select">Estat</th>
                                <th data-field="departament" data-filter-control="select">Departament</th>
                                <th data-field="nom_client">Nom del client</th>
                                <th data-field="nom_titular">Nom</th>
                                <th data-field="gestor_projecte" data-filter-control="select">Gestor</th>
                                <th data-field="data_prev_inici" data-filter-control="datepicker" data-sortable="true">Data inici</th>
                                <th data-field="data_prev_finalitzacio" data-filter-control="datepicker" data-sortable="true">Data finalització
                                </th>
                                <th>Editar</th>
                                <th>Ver</th>
                                <!--<th>Eliminar</th>-->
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
                                    <td>{{ $proyecto['fin_proyecto'] ? date('d-m-Y', strtotime($proyecto['fin_proyecto'])) : null }}</td>
                                    <td>
                                        <a href="{{ route('proyectos.edit', $proyecto->id) }}">
                                            <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                                <g fill="none" stroke="#000000" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M4.333 16.048L16.57 3.81a2.56 2.56 0 0 1 3.62 3.619L7.951 19.667a2 2 0 0 1-1.022.547L3 21l.786-3.93a2 2 0 0 1 .547-1.022Z" />
                                                    <path d="m14.5 6.5l3 3" />
                                                </g>
                                            </svg>
                                        </a>
                                    </td>
                                    <td>
                                        <a href="{{ route('movimientos.show', $proyecto) }}">
                                            <svg width="24" height="24" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="100"
                                                height="100" viewBox="0 0 50 50">
                                                <path
                                                    d="M 21 3 C 11.621094 3 4 10.621094 4 20 C 4 29.378906 11.621094 37 21 37 C 24.710938 37 28.140625 35.804688 30.9375 33.78125 L 44.09375 46.90625 L 46.90625 44.09375 L 33.90625 31.0625 C 36.460938 28.085938 38 24.222656 38 20 C 38 10.621094 30.378906 3 21 3 Z M 21 5 C 29.296875 5 36 11.703125 36 20 C 36 28.296875 29.296875 35 21 35 C 12.703125 35 6 28.296875 6 20 C 6 11.703125 12.703125 5 21 5 Z">
                                                </path>
                                            </svg>
                                        </a>
                                    </td>

                                    {{-- Eliminar proyecto --}}
                                    {{-- <td>
                                        <form action="{{ route('proyectos.destroy', $proyecto['id']) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button style="border: none; background: none;"><svg width="24" height="24" viewBox="0 0 24 24"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path fill="none" stroke="#000000" stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 6h16l-1.58 14.22A2 2 0 0 1 16.432 22H7.568a2 2 0 0 1-1.988-1.78L4 6Zm3.345-2.853A2 2 0 0 1 9.154 2h5.692a2 2 0 0 1 1.81 1.147L18 6H6l1.345-2.853ZM2 6h20m-12 5v5m4-5v5" />
                                                </svg></button>
                                        </form>
                                    </td> --}}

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
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>
