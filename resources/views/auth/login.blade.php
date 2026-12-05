@extends('layouts.auth')

@section('title', 'Masuk — RuangHadir')

@section('content')
<main class="min-h-screen w-full max-w-md mx-auto flex flex-col justify-between px-4 py-8 relative overflow-hidden">

    {{-- Lipa Sabbe woven accent (top right) --}}
    <div aria-hidden="true" class="pointer-events-none absolute -top-6 -right-6 w-52 h-52 opacity-25 text-outline-variant">
        <svg viewBox="0 0 160 160" fill="none" class="w-full h-full">
            <path d="M80 8L112 40L80 72L48 40L80 8Z" stroke="currentColor" stroke-width="1.2"></path>
            <path d="M128 56L160 88L128 120L96 88L128 56Z" stroke="currentColor" stroke-width="1.2"></path>
            <path d="M80 22L98 40L80 58L62 40L80 22Z" stroke="#B65F45" stroke-opacity="0.45" stroke-width="1"></path>
            <path d="M32 56L64 88L32 120L0 88L32 56Z" stroke="currentColor" stroke-width="1"></path>
            <path d="M80 104L112 136L80 168L48 136L80 104Z" stroke="currentColor" stroke-width="1"></path>
        </svg>
    </div>

    {{-- Pinisi horizon silhouette (bottom left) --}}
    <div aria-hidden="true" class="pointer-events-none absolute bottom-10 -left-6 w-48 h-32 opacity-10 text-primary">
        <svg viewBox="0 0 200 120" fill="none" class="w-full h-full">
            <path d="M82 18L82 78L44 78L82 18Z" fill="currentColor"></path>
            <path d="M90 28L126 78L90 78L90 28Z" fill="#B65F45"></path>
            <path d="M32 84H142L128 98H46L32 84Z" fill="currentColor"></path>
            <path d="M12 106C36 100 60 100 84 106C108 112 132 112 156 106C170 102 182 102 192 105" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"></path>
        </svg>
    </div>

    <header class="pt-6 pb-4 flex flex-col items-center text-center gap-3.5 relative z-10">
        <div class="w-16 h-16 rounded-xl bg-surface-container-lowest border border-outline-variant shadow-sm flex items-center justify-center">
            <x-ui.pinisi-logo class="w-9 h-9 text-primary" />
        </div>
        <div class="flex flex-col gap-1">
            <span class="font-headline text-title-lg text-primary tracking-tight">RuangHadir</span>
            <span class="font-label text-label-md text-on-surface-variant">Presensi Karyawan Terintegrasi</span>
        </div>
    </header>

    <section class="relative z-10 my-auto py-4">
        <article class="card-elevated flex flex-col">
            <x-ui.lipa-strip />
            <div class="p-6 flex flex-col gap-6">
                <header class="flex flex-col gap-2">
                    <h1 class="font-headline text-headline-lg-mobile text-on-surface text-balance">Selamat Datang Kembali</h1>
                    <p class="font-body text-body-md text-on-surface-variant text-pretty">Masuk dengan ID karyawan atau email kantor untuk mencatat kehadiran Anda hari ini.</p>
                </header>

                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span class="material-symbols-outlined" style="font-size: 18px;">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-4">
                    @csrf
                    <label class="flex flex-col gap-1.5">
                        <span class="field-label">ID Karyawan atau Email</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined input-icon">badge</span>
                            <input id="employee-id" name="login" type="text" value="{{ old('login') }}" placeholder="Contoh: RH-024 atau andi@celebeskarya.id" class="input input-with-icon" required autofocus>
                        </div>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <div class="flex items-center justify-between">
                            <span class="field-label">Kata Sandi</span>
                            <a href="{{ route('password.request') }}" class="font-label text-label-md text-secondary hover:underline">Lupa sandi?</a>
                        </div>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined input-icon">lock</span>
                            <input id="password-input" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" class="input input-with-icon pr-11" required>
                            <button type="button" id="toggle-password" aria-label="Tampilkan atau sembunyikan kata sandi" class="absolute right-3 text-on-surface-variant hover:text-primary p-1 rounded">
                                <span id="eye-icon" class="material-symbols-outlined" style="font-size: 20px;">visibility</span>
                            </button>
                        </div>
                    </label>

                    <div class="pt-2">
                        <button data-loading type="submit" class="btn btn-primary btn-block">
                            <span data-btn-text>Masuk ke RuangHadir</span>
                            <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
                        </button>
                    </div>
                </form>
            </div>
        </article>
    </section>

    <footer class="pt-6 pb-2 flex flex-col items-center gap-3 relative z-10">
        <div aria-hidden="true" class="w-36 h-2.5 text-outline-variant opacity-80">
            <svg viewBox="0 0 128 8" fill="none" class="w-full h-full">
                <path d="M0 4L8 0L16 4L24 0L32 4L40 0L48 4L56 0L64 4L72 0L80 4L88 0L96 4L104 0L112 4L120 0L128 4" stroke="currentColor" stroke-width="1.2"></path>
                <path d="M0 4L8 8L16 4L24 8L32 4L40 8L48 4L56 8L64 4L72 8L80 4L88 8L96 4L104 8L112 4L120 8L128 4" stroke="#B65F45" stroke-opacity="0.5" stroke-width="1"></path>
            </svg>
        </div>
        <p class="font-body text-label-md text-on-surface-variant text-center">{{ \App\Models\Setting::get('company_name', 'PT Celebes Karya Mandiri') }} • {{ \App\Models\Setting::get('company_city', 'Makassar') }}</p>
    </footer>
</main>
@endsection

@push('scripts')
<script>
    (function () {
        const input = document.getElementById('password-input');
        const icon = document.getElementById('eye-icon');
        document.getElementById('toggle-password').addEventListener('click', () => {
            if (input.type === 'password') { input.type = 'text'; icon.textContent = 'visibility_off'; }
            else { input.type = 'password'; icon.textContent = 'visibility'; }
        });
        document.getElementById('login-form').addEventListener('submit', function () {
            const btn = this.querySelector('[data-loading]');
            btn.disabled = true;
            btn.querySelector('[data-btn-text]').textContent = 'Memproses...';
        });
    })();
</script>
@endpush