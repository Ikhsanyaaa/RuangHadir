<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $departments = Department::withCount('employees')->orderBy('department_name')->get();

        return view('admin.departments.index', compact('departments'));
    }

    public function create(): View
    {
        return view('admin.departments.form', ['department' => new Department()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        Department::create($data);

        return redirect()->route('admin.departments.index')->with('status', 'Departemen berhasil ditambahkan.');
    }

    public function edit(Department $department): View
    {
        return view('admin.departments.form', compact('department'));
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $department->update($this->validateData($request));

        return redirect()->route('admin.departments.index')->with('status', 'Departemen berhasil diperbarui.');
    }

    public function destroy(Department $department): RedirectResponse
    {
        $department->update(['is_active' => false]);

        return back()->with('status', 'Departemen dinonaktifkan.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'department_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}