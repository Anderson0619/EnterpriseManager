@extends('layouts.app')

@section('title', 'Empleados | Enterprise Manager')
@section('header', 'Gestión de empleados')

@section('content')

    <div class="page-heading">
        <div>
            <h1 class="page-title">Empleados</h1>
            <p class="page-description">
                Administra la información de los colaboradores de la empresa.
            </p>
        </div>

        <a href="{{ route('employees.create') }}" class="btn btn-primary">
            + Nuevo empleado
        </a>
    </div>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif


    <form action="{{ route('employees.index') }}" method="GET" class="filters-form">

        <div class="form-group">
            <label for="search">Buscar empleado</label>

            <input type="text" name="search" id="search" placeholder="Nombre, apellido o correo..."
                value="{{ request('search') }}">
        </div>

        <div class="form-group">
            <label for="status">Estado</label>

            <select name="status" id="status">
                <option value="">Todos</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>
                    Activos
                </option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>
                    Inactivos
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="department_id">Departamento</label>

            <select name="department_id" id="department_id">
                <option value="">Todos</option>

                @foreach ($departments as $department)
                    <option value="{{ $department->id }}"
                        {{ request('department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">
                Buscar
            </button>

            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                Limpiar
            </a>
        </div>

    </form>


    <div class="table-container">

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Empleado</th>
                    <th>Correo electrónico</th>
                    <th>Cargo</th>
                    <th>Departamento</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($employees as $employee)
                    <tr>
                        <td>{{ $employee->id }}</td>

                        <td>
                            <strong>
                                {{ $employee->first_name }}
                                {{ $employee->last_name }}
                            </strong>
                        </td>

                        <td>{{ $employee->email }}</td>

                        <td>{{ $employee->position }}</td>
                        <td>
                            {{ $employee->department?->name ?? 'Sin departamento' }}
                        </td>

                        <td>
                            @if ($employee->is_active)
                                <span class="status-badge status-active">
                                    Activo
                                </span>
                            @else
                                <span class="status-badge status-inactive">
                                    Inactivo
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('employees.edit', $employee) }}" class="btn btn-edit">
                                    Editar
                                </a>

                                <form action="{{ route('employees.destroy', $employee) }}" method="POST"
                                    onsubmit="return confirm('¿Deseas eliminar este empleado?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty-state">
                            No hay empleados registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $employees->links() }}
        </div>

    </div>

@endsection
