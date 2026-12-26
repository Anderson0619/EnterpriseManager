
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo empleado | Enterprise Manager</title>
</head>
<body>

    <h1>Registrar empleado</h1>

    @if ($errors->any())
    <div>
        <strong>Hay errores en el formulario:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif 

    <form action="{{ route('employees.store') }}" method="POST">
    @csrf

        <div>
            <label for="first_name">Nombre:</label>
            <input type="text" id="first_name" name="first_name">
        </div>

        <br>

        <div>
            <label for="last_name">Apellido:</label>
            <input type="text" id="last_name" name="last_name">
        </div>

        <br>

        <div>
            <label for="email">Correo electrónico:</label>
            <input type="email" id="email" name="email">
        </div>

        <br>

        <div>
            <label for="phone">Teléfono:</label>
            <input type="text" id="phone" name="phone">
        </div>

        <br>

        <div>
            <label for="position">Cargo:</label>
            <input type="text" id="position" name="position">
        </div>

        <br>

        <div>
            <label for="hire_date">Fecha de contratación:</label>
            <input type="date" id="hire_date" name="hire_date">
        </div>

        <br>

        <div>
            <label for="is_active">Estado:</label>
            <select id="is_active" name="is_active">
                <option value="1">Activo</option>
                <option value="0">Inactivo</option>
            </select>
        </div>

        <br>

        <button type="submit">Guardar empleado</button>

        <a href="/employees">Volver al listado</a>

    </form>

</body>
</html>
