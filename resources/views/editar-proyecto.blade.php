<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Món Clínic Barcelona - Formulari</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-grid.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/crear-proyecto.css') }}">
    <script>
        function generarNombreProyecto() {
            var departamento = document.getElementById("departament").value;
            var fechaInicio = document.getElementById("data_inici").value.substring(0, 4);
            var nom_client = document.getElementById("nom_client").value.toUpperCase();
            var nom_client_projecte = document.getElementById("nom_client_projecte").value.toUpperCase();

            var inicialesDepartamento = document.getElementById("departament").selectedOptions[0].dataset.iniciales.toUpperCase();
            var nombreProyecto = inicialesDepartamento + fechaInicio + "-" + nom_client + "-" + nom_client_projecte;

            document.getElementById("nombre_proyecto").value = nombreProyecto;
        }
    </script>
</head>

<body>
    <div class="survey row container" style="">
        <div class="col-0 col-sm-0 col-md-1 col-lg-1 col-xl-1 col-xxl-2">
        </div>
        <div class="col-12 col-sm-12 col-md-10 col-lg-10 col-xl-10 col-xxl-8 formulario">
            <div class="card-text" style="background-color: white; padding: 30px; box-shadow: 0 3px 15px rgba(51, 51, 51, 0.2)">
                <div class="row" style="text-align: center; justify-content: center;">
                    <h1 style="font-size:1.5rem;">EDITAR UN PROJECTE</h1>
                </div>
                <span class="flag-icon flag-icon-es"></span>
                <form method="POST" action="{{ route('proyectos.update', $data['proyecto']) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <fieldset>
                        <legend>Dades Món Clínic</legend>
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 input__wrapper">
                                <label for="data_inici">Data prevista inici projecte<span style="color:#ffa100">*</span></label>
                                <input type="date" id="data_inici" name="inicio_proyecto" value="{{ $data['proyecto']['inicio_proyecto'] }}">
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 input__wrapper">
                                <label for="data_fi">Data prevista fi del projecte</label>
                                <input type="date" id="data_fi" name="fin_proyecto" value="{{ $data['proyecto']['fin_proyecto'] }}">
                            </div>
                            <div class="col-12 col-sm-12 col-md-12 col-lg-4 input__wrapper">
                                <label for="codi_sage">Codi Sage del Projecte</label>
                                <input type="text" id="codi_sage" name="codigo_sage" value="{{ $data['proyecto']['codigo_sage'] }}">
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 input__wrapper">
                                <label for="departament">Departament del projecte<span style="color:#ffa100">*</span></label>
                                {{ $data['proyecto']['departamento_id'] }}
                                <select id="departament" name="departamento_id">
                                    <option value="0" hidden selected>Seleccionar...</option>
                                    @foreach ($data['departamentos'] as $departamento)
                                        <option value="{{ $departamento['id'] }}" data-iniciales="{{ $departamento['iniciales'] }}"
                                            {{ $data['proyecto']['departamento_id'] == $departamento['id'] ? 'selected' : '' }}>
                                            {{ $departamento['departamento'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 input__wrapper">
                                <label>Statuts del projecte</label>
                                <select id="statuts" name="estado_id">
                                    @foreach ($data['estados'] as $estado)
                                        <option value="{{ $estado['id'] }}" {{ $data['proyecto']['estado_id'] == $estado['id'] ? 'selected' : '' }}>
                                            {{ $estado['estado'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 input__wrapper">
                                <label for="persona_alta">Persona que dona alta</label>
                                <input disabled type="text" id="persona_alta" value="{{ $data['proyecto']['user']['name'] }}">
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 input__wrapper">
                                <label for="gestor">Gestor del Projecte</label>
                                <input type="text" id="gestor" name="gestor_proyecto" value="{{ $data['proyecto']['gestor_proyecto'] }}">
                            </div>

                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Client</legend>
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-4 input__wrapper">
                                <label for="nom_client">Nom del client <span style="color:#ffa100">*</span></label>
                                <input type="text" id="nom_client" name="nombre_cliente" value="{{ $data['proyecto']['nombre_cliente'] }}">
                            </div>
                            <div class="col-12 col-sm-6 col-md-3 input__wrapper">
                                <label for="nif_client">NIF del client</label>
                                <input type="text" id="nif_client" name="nif_cliente" value="{{ $data['proyecto']['nif_cliente'] }}">
                            </div>
                            <div class="col-12 col-sm-12 col-md-5 input__wrapper">
                                <label for="nom_client_projecte">Nom del projecte <span style="color:#ffa100">*</span></label>
                                <input type="text" id="nom_client_projecte" name="nombre_proyecto_cliente"
                                    value="{{ $data['proyecto']['nombre_proyecto_cliente'] }}">
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Titular del projecte</legend>
                        <div class="row">
                            <div class="col-12 col-sm-6 col-md-6 col-lg-2 input__wrapper">
                                <label for="dni_titular">DNI</label>
                                <input type="text" id="dni_titular" name="dni_titular" value="{{ $data['proyecto']['dni_titular'] }}">
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-4 input__wrapper">
                                <label for="nom_titular">Nom</label>
                                <input type="text" id="nom_titular" name="nombre_titular" value="{{ $data['proyecto']['nombre_titular'] }}">
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-3 input__wrapper">
                                <label for="instituto">Instituto</label>
                                <input type="text" id="instituto" name="instituto_titular" value="{{ $data['proyecto']['instituto_titular'] }}">
                            </div>
                            <div class="col-12 col-sm-6 col-md-6 col-lg-3 input__wrapper">
                                <label for="servicio">Servicio</label>
                                <input type="text" id="servicio" name="servicio_titular" value="{{ $data['proyecto']['servicio_titular'] }}">
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Proposta descripció de projecte</legend>
                        <div class="row">
                            <div class="col-10 input__wrapper">
                                <input type="text" id="nombre_proyecto" name="descripcion_proyecto" value="{{ $data['proyecto']['descripcion_proyecto'] }}">
                            </div>
                            <div class="col-2 input__wrapper">
                                <button type="button" class="button generate" onclick="generarNombreProyecto()">GENERAR</button>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend>Pujar arxius</legend>
                        <div class="row">
                            <div class="col-6 input__wrapper">
                                <label for="link_presupost">Presupost</label>
                                <input type="file" id="link_presupost">
                            </div>
                            <div class="col-6 input__wrapper">
                                <label for="link_contracte">Contracte</label>
                                <input type="file" id="link_contracte">
                            </div>
                        </div>
                    </fieldset>
                    <div class="row">
                        <div class="col-9" style="padding-right: 0px;">
                            <button type="submit" class="button send" id="enviar">ENVIAR</button>
                        </div>
                        <div class="col-3" style="padding-left: 0px;">
                            <button type="button" onclick="window.location='{{ url('/proyectos') }}'" class="button cancel" id="cancel">
                                CANCELAR
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="col-0 col-sm-0 col-md-1 col-lg-1 col-xl-1 col-xxl-2">
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
</body>

</html>
