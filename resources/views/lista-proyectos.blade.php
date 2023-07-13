<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proyectos</title>
</head>

<body>
    <button class="crear-proyecto-button"><a style="color: black" href="{{ route('proyectos.create') }}">Crear proyecto</a></button>
    <table border="1px">
        @foreach ($proyectos as $key => $proyecto)
            <tr>
                <th>ID</th>
                <th>Data prevista d'inici del projecte</th>
                <th>Data prevista de finalització del projecte</th>
                <th>Codi Sage del Projecte</th>
                <th>Departament del projecte</th>
                <th>Estat del projecte</th>
                <th>Persona que dóna d'alta</th>
                <th>Gestor del Projecte</th>
                <th>Nom del client</th>
                <th>NIF del client</th>
                <th>Nom del projecte</th>
                <th>DNI</th>
                <th>Nom</th>
                <th>Institut</th>
                <th>Servei</th>
                <th>Descripció del projecte</th>
                <th rowspan="2">
                    <button style="border: none;" type="submit">✏️</button>
                </th>
                <th rowspan="2">
                    <form action="{{ route('proyectos.destroy', $proyecto['id']) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button style="border: none;">🗑️</button>
                    </form>
                </th>
            </tr>

            <tr>
                <td>{{ $proyecto['id'] }}</td>
                <td>{{ $proyecto['inicio_proyecto'] }}</td>
                <td>{{ $proyecto['fin_proyecto'] }}</td>
                <td>{{ $proyecto['codigo_sage'] }}</td>
                <td>{{ $proyecto['departamento_id'] }}</td>
                <td>{{ $proyecto['estado_id'] }}</td>
                <td>{{ $proyecto['user_id'] }}</td>
                <td>{{ $proyecto['gestor_proyecto'] }}</td>
                <td>{{ $proyecto['nombre_cliente'] }}</td>
                <td>{{ $proyecto['nif_cliente'] }}</td>
                <td>{{ $proyecto['nombre_proyecto_cliente'] }}</td>
                <td>{{ $proyecto['dni_titular'] }}</td>
                <td>{{ $proyecto['nombre_titular'] }}</td>
                <td>{{ $proyecto['instituto_titular'] }}</td>
                <td>{{ $proyecto['servicio_titular'] }}</td>
                <td>{{ $proyecto['descripcion_proyecto'] }}</td>
            </tr>
        @endforeach
    </table>
    <br>
    <p><a href="{{ route('logout') }}">Logout</a></p>
</body>

</html>

<style>
    a {
        text-decoration: none;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 80px;
    }

    th,
    td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #f5f5f5;
    }

    .crear-proyecto-button {
        position: absolute;
        top: 20px;
        right: 20px;
        margin-bottom: 10px;
        padding: 10px 20px;
        background-color: #4CAF50;
        color: white;
        text-decoration: none;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .crear-proyecto-button:hover {
        background-color: #45a049;
    }

    .crear-proyecto-button i {
        margin-right: 5px;
    }
</style>
