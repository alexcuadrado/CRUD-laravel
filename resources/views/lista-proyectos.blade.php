<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Proyectos</title>
</head>

<body>
    <button onclick="window.location='{{ route('proyectos.create') }}'"
    class="crear-proyecto-button">
        Crear proyecto
    </button>
    <table border="1px">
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
            <th colspan="2"> Acciones </th>
        </tr>
        @foreach ($proyectos as $key => $proyecto)
            <tr>
                <td>{{ $proyecto['id'] }}</td>
                <td>{{ date('d-m-Y', strtotime($proyecto['inicio_proyecto'])) }}</td>
                <td>{{ date('d-m-Y', strtotime($proyecto['fin_proyecto'])) }}</td>
                <td>{{ $proyecto['codigo_sage'] }}</td>
                <td>{{ $proyecto['departamento']['departamento'] ?? $proyecto['departamento'] }}</td>
                <td>{{ $proyecto['estado']['estado'] ?? $proyecto['estado'] }}</td>
                <td>{{ $proyecto['user']['name'] }}</td>
                <td>{{ $proyecto['gestor_proyecto'] }}</td>
                <td>{{ $proyecto['nombre_cliente'] }}</td>
                <td>{{ $proyecto['nif_cliente'] }}</td>
                <td>{{ $proyecto['nombre_proyecto_cliente'] }}</td>
                <td>{{ $proyecto['dni_titular'] }}</td>
                <td>{{ $proyecto['nombre_titular'] }}</td>
                <td>{{ $proyecto['instituto_titular'] }}</td>
                <td>{{ $proyecto['servicio_titular'] }}</td>
                <td>{{ $proyecto['descripcion_proyecto'] }}</td>
                <td>
                    <a href="{{ route('proyectos.edit', $proyecto->id) }}">
                        ✏️
                    </a>
                </td>
                <td>
                    <form action="{{ route('proyectos.destroy', $proyecto->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button style="border: none; background: none;">🗑️</button>
                    </form>
                </td>
                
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
