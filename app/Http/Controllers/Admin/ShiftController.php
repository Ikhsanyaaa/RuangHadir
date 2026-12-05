<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShiftController extends Controller
{
    public function index(): View
    {
        $shifts = Shift::orderBy('start_time')->get();

        return view('admin.shifts.index', compact('shifts'));
    }

    public function create(): View
    {
        return view('admin.shifts.form', ['shift' => new Shift([
            'late_tolerance_minutes' => 10,
            'checkin_open_minutes' => 120,
            'checkout_grace_minutes' => 60,
            'is_overnight' => false,
            'is_active' => true,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Shift::create($this->validateData($request));

        return redirect()->route('admin.shifts.index')->with('status', 'Shift berhasil ditambahkan.');
    }

    public function edit(Shift $shift): View
    {
        return view('admin.shifts.form', compact('shift'));
    }

    public function update(Request $request, Shift $shift): RedirectResponse
    {
        $shift->update($this->validateData($request));

        return redirect()->route('admin.shifts.index')->with('status', 'Shift berhasil diperbarui.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $shift->update(['is_active' => false]);

        return back()->with('status', 'Shift dinonaktifkan.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'shift_name' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i'],
            'late_tolerance_minutes' => ['required', 'integer', 'min:0'],
            'checkin_open_minutes' => ['required', 'integer', 'min:0'],
            'checkout_grace_minutes' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_overnight'] = $request->boolean('is_overnight');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}