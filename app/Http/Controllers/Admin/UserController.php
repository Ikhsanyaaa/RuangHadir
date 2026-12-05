<?php

namespace App\Http\Controllers\Admin;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::orderBy('name')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => Role::Employee, 'is_active' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['password'] = $request->input('password') ?: 'password';
        User::create($data);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validateData($request, $user);
        if (! empty($request->input('password'))) {
            $data['password'] = $request->input('password');
        }
        $user->update($data);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        $user->update(['is_active' => false]);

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