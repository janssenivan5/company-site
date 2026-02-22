<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    private function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'min:5', 'max:20'],
            'age'     => ['required', 'integer', 'gt:20'],
            'address' => ['required', 'string', 'min:10', 'max:40'],
            'phone'   => ['required', 'regex:/^08[0-9]{7,10}$/'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        Employee::create($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate($this->rules());
        $employee->update($validated);

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()->route('employees.index')
            ->with('success', 'Karyawan berhasil dihapus.');
    }
}
