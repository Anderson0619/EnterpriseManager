<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;

class DashboardController extends Controller
{
    public function index()
    {
        // Total de empleados registrados.
        $totalEmployees = Employee::count();

        // Total de departamentos registrados.
        $totalDepartments = Department::count();

        // Total de empleados activos.
        $activeEmployees = Employee::where('is_active', true)->count();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'activeEmployees'
        ));
    }
}
