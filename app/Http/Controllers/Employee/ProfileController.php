<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProfileController extends Controller
{
    public function index(Request $request): View
    {
        $employee = $request->user()->employee->load(['department', 'position', 'workLocation']);

        return view('employee.profile', compact('employee'));
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = $request->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini salah.']);
        }

        $user->update(['password' => $data['password']]);

        return back()->with('status', 'Kata sandi berhasil diperbarui.');
    }

    public function photo(Request $request): StreamedResponse
    {
        $employee = $request->user()->employee;

        abort_unless($employee?->profile_photo_path && Storage::disk('local')->exists($employee->profile_photo_path), 404);

        return Storage::disk('local')->response($employee->profile_photo_path);
    }

    public function notifications(Request $request): View
    {
        $notifications = Notification::where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->get();

        Notification::where('user_id', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('employee.notifications', compact('notifications'));
    }
}