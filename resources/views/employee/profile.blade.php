@extends('layouts.employee')

@section('title', 'Profil — RuangHadir')

@section('content')
<header class="px-4 pt-6 pb-3 flex flex-col gap-1">
    <h1 class="font-headline text-headline-lg-mobile text-on-surface">Profil Saya</h1>
    <span class="font-label text-label-md text-on-surface-variant">Informasi akun dan pekerjaan</span>
</header>

<main class="employee-main">
    @if(session('status'))
        <div class="alert alert-success" role="status"><span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span><span>{{ session('status') }}</span></div>
    @endif

    {{-- Identity card --}}
    <section class="card overflow-hidden">
        <x-ui.lipa-strip />
        <div class="p-5 flex items-center gap-4">
            @if($employee->profile_photo_path)
                <img src="{{ route('employee.profile.photo') }}" alt="Foto {{ $employee->full_name }}" class="avatar w-16 h-16">
            @else
                <div class="avatar w-16 h-16 bg-primary-container text-primary flex items-center justify-center font-headline text-headline-md">{{ $employee->initials }}</div>
            @endif
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-on-surface">{{ $employee->full_name }}</span>
                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $employee->employee_number }}</span>
            </div>
        </div>
        <dl class="px-5 pb-5 grid grid-cols-1 gap-3">
            @foreach([
                'Email' => $employee->email,
                'Telepon' => $employee->phone ?? '-',
                'Departemen' => $employee->department?->department_name ?? '-',
                'Jabatan' => $employee->position?->position_name ?? '-',
                'Lokasi Kerja' => $employee->workLocation?->location_name ?? '-',
                'Tanggal Bergabung' => $employee->join_date?->translatedFormat('j F Y') ?? '-',
            ] as $label => $value)
                <div class="flex items-center justify-between gap-3 py-2 border-b border-outline-variant/60">
                    <dt class="font-label text-label-md text-on-surface-variant">{{ $label }}</dt>
                    <dd class="font-label text-label-lg text-on-surface text-right">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    {{-- Change password --}}
    <form method="POST" action="{{ route('employee.profile.password') }}" class="card p-5 flex flex-col gap-4">
        @csrf
        <h2 class="font-headline text-title-md text-on-surface">Ubah Kata Sandi</h2>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Kata Sandi Saat Ini</span>
            <input type="password" name="current_password" class="input" required>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Kata Sandi Baru</span>
            <input type="password" name="password" class="input" required>
        </label>
        <label class="flex flex-col gap-1.5">
            <span class="field-label">Konfirmasi Kata Sandi Baru</span>
            <input type="password" name="password_confirmation" class="input" required>
        </label>
        @if($errors->any())
            <div class="alert alert-error"><span>{{ $errors->first() }}</span></div>
        @endif
        <button type="submit" class="btn btn-outline btn-block">Perbarui Kata Sandi</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-danger btn-block">
            <span class="material-symbols-outlined" style="font-size: 18px;">logout</span><span>Keluar</span>
        </button>
    </form>
</main>
@endsection