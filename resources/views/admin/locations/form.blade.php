@extends('layouts.admin')
@section('title', ($location->exists ? 'Ubah' : 'Tambah') . ' Lokasi — RuangHadir')
@section('content')
<x-admin.page-header title="{{ $location->exists ? 'Ubah Lokasi Kerja' : 'Tambah Lokasi Kerja' }}" />
<x-admin.flash />
<form method="POST" action="{{ $location->exists ? route('admin.locations.update', $location) : route('admin.locations.store') }}" class="card p-6 flex flex-col gap-4 max-w-2xl">
    @csrf @if($location->exists) @method('PUT') @endif
    <label class="flex flex-col gap-1.5"><span class="field-label">Nama Lokasi</span><input name="location_name" value="{{ old('location_name', $location->location_name) }}" class="input" required></label>
    <label class="flex flex-col gap-1.5"><span class="field-label">Alamat</span><input name="address" value="{{ old('address', $location->address) }}" class="input"></label>
    <div class="grid grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Latitude</span><input type="number" step="0.0000001" id="latitude" name="latitude" value="{{ old('latitude', $location->latitude) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Longitude</span><input type="number" step="0.0000001" id="longitude" name="longitude" value="{{ old('longitude', $location->longitude) }}" class="input" required></label>
    </div>
    <div class="flex flex-col gap-1.5">
        <span class="field-label">Peta Lokasi <span class="text-on-surface-variant">(klik peta untuk mengisi koordinat)</span></span>
        <x-ui.google-map
            :lat="old('latitude', $location->latitude ?? -5.147665)"
            :lng="old('longitude', $location->longitude ?? 119.415210)"
            :radius="old('allowed_radius_meters', $location->allowed_radius_meters ?? 100)"
            :title="old('location_name', $location->location_name ?? 'Lokasi Kerja')"
            :clickable="true"
            lat-input="#latitude"
            lng-input="#longitude"
            height="240px" />
    </div>
    <div class="grid grid-cols-2 gap-4">
        <label class="flex flex-col gap-1.5"><span class="field-label">Radius (meter)</span><input type="number" min="10" name="allowed_radius_meters" value="{{ old('allowed_radius_meters', $location->allowed_radius_meters) }}" class="input" required></label>
        <label class="flex flex-col gap-1.5"><span class="field-label">Akurasi Maks (meter)</span><input type="number" min="5" name="max_gps_accuracy_meters" value="{{ old('max_gps_accuracy_meters', $location->max_gps_accuracy_meters) }}" class="input" required></label>
    </div>
    <label class="inline-flex items-center gap-2"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $location->is_active ?? true)) class="rounded border-outline-variant text-primary focus:ring-primary"><span class="field-label">Aktif</span></label>
    <div class="flex gap-3"><button class="btn btn-primary">Simpan</button><a href="{{ route('admin.locations.index') }}" class="btn btn-outline">Batal</a></div>
</form>
@endsection