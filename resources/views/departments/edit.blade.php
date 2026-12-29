@extends('layouts.app')

@section('title', 'Editar departamento | Enterprise Manager')
@section('header', 'Editar departamento')

@section('content')

    <h1 class="page-title">Editar departamento</h1>

    <p class="page-description">
        Modifica la información de {{ $department->name }}.
    </p>

    <div class="form-container">
        <form action="{{ route('departments.update', $department) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid">

                <div class="form-group">
                    <label for="name">Nombre del departamento</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $department->name) }}"
                        required
                    >

                    @error('name')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="is_active">Estado</label>

                    <select name="is_active" id="is_active" required>
                        <option value="1" {{ old('is_active', (string) $department->is_active) === '1' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0" {{ old('is_active', (string) $department->is_active) === '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>

                    @error('is_active')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="description">Descripción</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                    >{{ old('description', $department->description) }}</textarea>

                    @error('description')
                        <span class="validation-error">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    Actualizar departamento
                </button>
            </div>
        </form>
    </div>

@endsection
