@extends('layouts.app')

@section('title', 'Editar empleado | Enterprise Manager')
@section('header', 'Editar empleado')

@section('content')

    <div class="page-heading">
        <div>
            <h1 class="page-title">Editar empleado</h1>
            <p class="page-description">
                Actualiza la información de {{ $employee->first_name }}
                {{ $employee->last_name }}.
            </p>
        </div>
    </div>

    <div class="form-container">

        <form action="{{ route('employees.update', $employee) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label for="first_name">Nombre</label>
                    <input type="text" id="first_name" name="first_name"
                        value="{{ old('first_name', $employee->first_name) }}" required>
                    @error('first_name')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="last_name">Apellido</label>
                    <input type="text" id="last_name" name="last_name"
                        value="{{ old('last_name', $employee->last_name) }}" required>
                    @error('last_name')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Correo electrónico</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $employee->email) }}"
                        required>
                    @error('email')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $employee->phone) }}">
                    @error('phone')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="position">Cargo</label>
                    <input type="text" id="position" name="position" value="{{ old('position', $employee->position) }}"
                        required>
                    @error('position')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="department_id">Departamento</label>

                    <select name="department_id" id="department_id">
                        <option value="">Sin departamento</option>

                        @foreach ($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id', $employee->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('department_id')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>


                <div class="form-group">
                    <label for="hire_date">Fecha de contratación</label>
                    <input type="date" id="hire_date" name="hire_date"
                        value="{{ old('hire_date', $employee->hire_date) }}">
                    @error('hire_date')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_active">Estado</label>
                    <select id="is_active" name="is_active" required>
                        <option value="1"
                            {{ old('is_active', (string) $employee->is_active) == '1' ? 'selected' : '' }}>
                            Activo
                        </option>
                        <option value="0"
                            {{ old('is_active', (string) $employee->is_active) == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                    @error('is_active')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    Actualizar empleado
                </button>

                <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>
            </div>

        </form>

    </div>

@endsection
