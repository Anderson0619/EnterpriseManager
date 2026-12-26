<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Empleados | Enterprise Manager</title>
</head>
<body>

    <h1 style="color: green; text-align: center">Gestión de empleados</h1>

    <a href="{{ route('employees.create') }}">
        Nuevo empleado
    </a>

    <h2>Listado de empleados</h2>

    <p>Total de empleados: {{ $employees->count() }}</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Correo</th>
                <th>Cargo</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->first_name }}</td>
                    <td>{{ $employee->last_name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->position }}</td>
                    <td>
                        {{ $employee->is_active ? 'Activo' : 'Inactivo' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No existen empleados registrados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
