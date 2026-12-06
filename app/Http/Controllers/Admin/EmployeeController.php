<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use App\Models\User;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $departmentId = $request->query('department_id');

        $employees = Employee::with(['department', 'position', 'workLocation'])
            ->when($search, fn ($q) => $q->where('full_name', 'like', "%{$search}%")
                ->orWhere('employee_number', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"))
            ->when($departmentId, fn ($q) => $q->where('department_id', $departmentId))
            ->orderBy('employee_number')
            ->paginate(15)
            ->withQueryString();

        $departments = Department::orderBy('department_name')->get();

        return view('admin.employees.index', compact('employees', 'departments', 'search', 'departmentId'));
    }

    public function create(): View
    {
        $this->authorize('manageEmployees');

        return view('admin.employees.form', [
            'employee' => new Employee(['employment_status' => 'active']),
            'departments' => Department::where('is_active', true)->get(),
            'positions' => Position::where('is_active', true)->get(),
            'locations' => WorkLocation::where('is_active', true)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manageEmployees');

        $data = $this->validateData($request);
        $password = $request->input('password') ?: 'password';

        DB::transaction(function () use ($data, $password) {
            $employee = Employee::create($data);
            User::create([
                'name' => $employee->full_name,
                'email' => $employee->email,
                'employee_number' => $employee->employee_number,
                'employee_id' => $employee->id,
                'password' => $password,
                'role' => Role::Employee,
                'is_active' => true,
            ]);
        });

        return redirect()->route('admin.employees.index')->with('status', "Karyawan berhasil ditambahkan. Kata sandi akun: {$password}");
    }

    public function show(Employee $employee): View
    {
        $employee->load(['department', 'position', 'workLocation', 'user']);
        $attendances = $employee->attendances()->with('schedule.shift')->orderByDesc('work_date')->limit(10)->get();
        $leaveRequests = $employee->leaveRequests()->orderByDesc('created_at')->get();

        return view('admin.employees.show', compact('employee', 'attendances', 'leaveRequests'));
    }

    public function edit(Employee $employee): View
    {
        $this->authorize('manageEmployees');

        return view('admin.employees.form', [
            'employee' => $employee,
            'departments' => Department::where('is_active', true)->get(),
            'positions' => Position::where('is_active', true)->get(),
            'locations' => WorkLocation::where('is_active', true)->get(),
        ]);
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $this->authorize('manageEmployees');

        $employee->update($this->validateData($request, $employee));

        // Keep the linked login account in sync (email + optional password reset).
        $password = $request->input('password');
        User::where('employee_id', $employee->id)->get()->each(function (User $user) use ($employee, $password) {
            $user->email = $employee->email;
            if (! empty($password)) {
                $user->password = $password;
            }
            $user->save();
        });

        $message = 'Data karyawan berhasil diperbarui.';
        if (! empty($password)) {
            $message .= " Kata sandi akun: {$password}";
        }

        return redirect()->route('admin.employees.index')->with('status', $message);
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $this->authorize('manageEmployees');

        DB::transaction(function () use ($employee) {
            $employee->update(['employment_status' => 'inactive']);
            User::where('employee_id', $employee->id)->update(['is_active' => false]);
        });

        return back()->with('status', 'Karyawan dinonaktifkan.');
    }

    private function validateData(Request $request, ?Employee $employee = null): array
    {
        $numberRule = ['required', 'string', 'max:50'];
        $emailRule = ['required', 'email', 'max:150'];
        if ($employee) {
            $numberRule[] = \Illuminate\Validation\Rule::unique('employees', 'employee_number')->ignore($employee->id);
            $emailRule[] = \Illuminate\Validation\Rule::unique('employees', 'email')->ignore($employee->id);
        } else {
            $numberRule[] = 'unique:employees,employee_number';
            $emailRule[] = 'unique:employees,email';
        }

        return $request->validate([
            'employee_number' => $numberRule,
            'full_name' => ['required', 'string', 'max:100'],
            'email' => $emailRule,
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position_id' => ['nullable', 'exists:positions,id'],
            'work_location_id' => ['nullable', 'exists:work_locations,id'],
            'join_date' => ['nullable', 'date'],
            'employment_status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
    }
}