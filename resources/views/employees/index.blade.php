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

    </div>

@endsection
