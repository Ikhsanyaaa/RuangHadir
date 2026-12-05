<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkLocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(): View
    {
        $locations = WorkLocation::orderBy('location_name')->get();

        return view('admin.locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('admin.locations.form', ['location' => new WorkLocation([
            'allowed_radius_meters' => 100,
            'max_gps_accuracy_meters' => 50,
            'is_active' => true,
        ])]);
    }

    public function store(Request $request): RedirectResponse
    {
        WorkLocation::create($this->validateData($request));

        return redirect()->route('admin.locations.index')->with('status', 'Lokasi kerja berhasil ditambahkan.');
    }

    public function edit(WorkLocation $location): View
    {
        return view('admin.locations.form', compact('location'));
    }

    public function update(Request $request, WorkLocation $location): RedirectResponse
    {
        $location->update($this->validateData($request));

        return redirect()->route('admin.locations.index')->with('status', 'Lokasi kerja berhasil diperbarui.');
    }

    public function destroy(WorkLocation $location): RedirectResponse
    {
        $location->update(['is_active' => false]);

        return back()->with('status', 'Lokasi kerja dinonaktifkan.');
    }

    private function validateData(Request $request): array
    {
        $data = $request->validate([
            'location_name' => ['required', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'allowed_radius_meters' => ['required', 'integer', 'min:10', 'max:5000'],
            'max_gps_accuracy_meters' => ['required', 'integer', 'min:5', 'max:500'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}