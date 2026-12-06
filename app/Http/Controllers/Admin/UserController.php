<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function __construct(private AuditService $audit) {}

    public function index(): View
    {
        $this->authorize('manageUsers');

        $users = User::orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        $this->authorize('manageUsers');

        return view('admin.users.form', ['user' => new User(['role' => Role::Employee, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('manageUsers');

        $data = $this->validateData($request);
        $data['password'] = $request->input('password') ?: 'password';
        $user = User::create($data);

        $this->audit->log('user.create', 'User', $user->id, null, [
            'name' => $user->name,
            'role' => $user->role->value,
        ]);

        return redirect()->route('admin.users.index')->with('status', "Pengguna berhasil ditambahkan. Kata sandi: {$data['password']}");
    }

    public function edit(User $user): View
    {
        $this->authorize('manageUsers');

        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageUsers');

        $data = $this->validateData($request, $user);
        if (! empty($request->input('password'))) {
            $data['password'] = $request->input('password');
        }

        $old = $user->only(['name', 'email', 'role', 'is_active']);
        $user->update($data);

        $this->audit->log('user.update', 'User', $user->id, $old, $user->only(['name', 'email', 'role', 'is_active']));

        $message = 'Pengguna berhasil diperbarui.';
        if (! empty($request->input('password'))) {
            $message .= " Kata sandi: {$request->input('password')}";
        }

        return redirect()->route('admin.users.index')->with('status', $message);
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manageUsers');

        // Defense in depth (Issue #1): a Super Admin account may only be
        // deactivated by a Super Admin. Supervisors and HRD never reach this
        // point because `manageUsers` is Super Admin only, but the explicit
        // guard keeps the rule safe if the matrix is ever widened.
        abort_if(
            $user->isSuperAdmin() && ! $request->user()->isSuperAdmin(),
            403,
            'Anda tidak diizinkan menonaktifkan akun Super Admin.'
        );

        abort_if(
            $user->id === $request->user()->id,
            422,
            'Anda tidak dapat menonaktifkan akun Anda sendiri.'
        );

        $old = $user->only(['is_active']);
        $user->update(['is_active' => false]);

        $this->audit->log('user.deactivate', 'User', $user->id, $old, ['is_active' => false]);

        return back()->with('status', 'Pengguna dinonaktifkan.');
    }

    private function validateData(Request $request, ?User $user = null): array
    {
        $emailRule = ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)];

        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => $emailRule,
            'role' => ['required', Rule::in(Role::values())],
            'password' => ['nullable', 'string', 'min:8'],
        ]) + ['is_active' => $request->boolean('is_active')];
    }
}