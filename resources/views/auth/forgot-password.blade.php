@extends('layouts.auth')

@section('title', 'Lupa Sandi — RuangHadir')

@section('content')
<main class="min-h-screen w-full max-w-md mx-auto flex flex-col justify-center px-4 py-8 gap-6">
    <div class="flex flex-col items-center gap-3 text-center">
        <div class="w-16 h-16 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-sm flex items-center justify-center">
            <x-ui.pinisi-logo class="w-9 h-9 text-primary" />
        </div>
        <h1 class="font-headline text-headline-lg-mobile text-on-surface">Lupa Kata Sandi</h1>
        <p class="font-body text-body-md text-on-surface-variant">Masukkan ID karyawan atau email kantor Anda. Tim HRD akan membantu memulihkan akses akun Anda.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success" role="status">
            <span class="material-symbols-outlined" style="font-size: 18px;">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <form method="POST" action="{{ route('password.send') }}" class="card p-6 flex flex-col gap-4">
        @csrf
        <label class="flex flex-col gap-1.5">
            <span class="field-label">ID Karyawan atau Email</span>
            <input name="login" type="text" value="{{ old('login') }}" class="input" placeholder="RH-024 atau email kantor" required autofocus>
        </label>
        @if ($errors->any())
            <span class="field-error">{{ $errors->first() }}</span>
        @endif
        <button type="submit" class="btn btn-primary btn-block">Kirim Permintaan</button>
        <a href="{{ route('login') }}" class="font-label text-label-md text-primary hover:underline text-center">Kembali ke halaman masuk</a>
    </form>
</main>
@endsection