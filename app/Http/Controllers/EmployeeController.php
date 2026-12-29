<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;

class EmployeeController extends Controller
{
    // Mostrar todos los empleados.

    public function index(Request $request)
    {
        $query = Employee::with('department');

        // Búsqueda por nombre, apellido o correo.
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'LIKE', "%{$search}%")
                    ->orWhere('last_name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        // Filtrar por estado.
        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        // Filtrar por departamento.
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Obtener empleados paginados.
        $employees = $query
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Departamentos disponibles para el filtro.
        $departments = Department::orderBy('name')->get();

        return view('employees.index', compact(
            'employees',
            'departments'
        ));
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
