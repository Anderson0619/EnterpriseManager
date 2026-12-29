
@extends('layouts.app')

@section('title', 'Dashboard | Enterprise Manager')

@section('header', 'Dashboard')

@section('content')

    <h1 class="page-title">Dashboard</h1>

    <p class="page-description">
        Bienvenido al panel de administración empresarial.
    </p>

    <div class="stats-grid">

        <div class="stat-card">
            <h3>Total de empleados</h3>
            <div class="stat-value">{{ $totalEmployees }}</div>
        </div>

        <div class="stat-card">
            <h3>Departamentos</h3>
            <div class="stat-value">{{ $totalDepartments }}</div>
        </div>

        <div class="stat-card">
            <h3>Empleados activos</h3>
            <div class="stat-value">{{ $activeEmployees }}</div>
        </div>

    </div>

@endsection
