<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;

class EmployeeController extends Controller
{
    // Mostrar todos los empleados.
    public function index()
    {
        $employees = Employee::with('department')
            ->orderBy('id', 'desc')
            ->get();

        return view('employees.index', compact('employees'));
    }

    // Mostrar formulario de creación.
    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.create', compact('departments'));
    }

    // Mostrar formulario de edición.
    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('employees.edit', compact('employee', 'departments'));
    }

    // Guardar un nuevo empleado.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:employees,email',
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:100',
            'hire_date' => 'nullable|date',
            'is_active' => 'required|boolean',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        Employee::create($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado registrado correctamente.');
    }

    // Actualizar un empleado.
    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:employees,email,' . $employee->id,
            'phone' => 'nullable|string|max:20',
            'position' => 'required|string|max:100',
            'hire_date' => 'nullable|date',
            'is_active' => 'required|boolean',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $employee->update($validated);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado actualizado correctamente.');
    }

    // Eliminar un empleado.
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Empleado eliminado correctamente.');
    }
}
