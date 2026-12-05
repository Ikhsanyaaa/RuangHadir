<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PositionController extends Controller
{
    public function index(): View
    {
        $positions = Position::withCount('employees')->orderBy('position_name')->get();

        return view('admin.positions.index', compact('positions'));
    }

    public function create(): View
    {
        return view('admin.positions.form', ['position' => new Position()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Position::create($this->validateData($request));

        return redirect()->route('admin.positions.index')->with('status', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Position $position): View
    {
        return view('admin.positions.form', compact('position'));
    }

    public function update(Request $request, Position $position): RedirectResponse
    {
        $position->update($this->validateData($request));

        return redirect()->route('admin.positions.index')->with('status', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Position $position): RedirectResponse
    {
        $position->update(['is_active' => false]);

        return back()->with('status', 'Jabatan dinonaktifkan.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'position_name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}