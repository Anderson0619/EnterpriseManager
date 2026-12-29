@extends('layouts.app')

@section('title', 'Departamentos | Enterprise Manager')
@section('header', 'Gestión de departamentos')

@section('content')

    <div class="page-heading">
        <div>
            <h1 class="page-title">Departamentos</h1>
            <p class="page-description">
                Administra las áreas de tu organización.
            </p>
        </div>

        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            + Nuevo departamento
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Departamento</th>
                    <th>Descripción</th>
                    <th>Empleados</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse($departments as $department)
                    <tr>
                        <td>
                            <strong>{{ $department->name }}</strong>
                        </td>

                        <td>
                            {{ $department->description ?? 'Sin descripción' }}
                        </td>

                        <td>
                            {{ $department->employees_count }}
                        </td>

                        <td>
                            @if($department->is_active)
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
                                <a href="{{ route('departments.edit', $department) }}"
                                   class="btn btn-edit">
                                    Editar
                                </a>

                                <form action="{{ route('departments.destroy', $department) }}"
                                      method="POST"
                                      onsubmit="return confirm('¿Estás seguro de eliminar este departamento?')">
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
                        <td colspan="5" class="empty-state">
                            No hay departamentos registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
