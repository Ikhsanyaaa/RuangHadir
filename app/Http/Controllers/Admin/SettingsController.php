<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const KEYS = [
        'company_name', 'company_city', 'app_timezone',
        'default_allowed_radius_meters', 'default_max_gps_accuracy_meters',
        'default_late_tolerance_minutes', 'annual_leave_balance',
    ];

    public function index(): View
    {
        $settings = Setting::whereIn('setting_key', self::KEYS)
            ->get()
            ->keyBy('setting_key');

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'max:150'],
            'company_city' => ['nullable', 'string', 'max:100'],
            'app_timezone' => ['required', 'string', 'max:64'],
            'default_allowed_radius_meters' => ['required', 'integer', 'min:10'],
            'default_max_gps_accuracy_meters' => ['required', 'integer', 'min:5'],
            'default_late_tolerance_minutes' => ['required', 'integer', 'min:0'],
            'annual_leave_balance' => ['required', 'integer', 'min:0'],
        ]);

        foreach ($data as $key => $value) {
            Setting::put($key, $value, $this->description($key));
        }

        return back()->with('status', 'Pengaturan berhasil disimpan.');
    }

    private function description(string $key): string
    {
        return match ($key) {
            'company_name' => 'Nama perusahaan',
            'company_city' => 'Kota perusahaan',
            'app_timezone' => 'Zona waktu aplikasi (WITA)',
            'default_allowed_radius_meters' => 'Radius geofence default (meter)',
            'default_max_gps_accuracy_meters' => 'Akurasi GPS maksimum default (meter)',
            'default_late_tolerance_minutes' => 'Toleransi keterlambatan default (menit)',
            'annual_leave_balance' => 'Jatah cuti tahunan default',
            default => $key,
        };
    }
}