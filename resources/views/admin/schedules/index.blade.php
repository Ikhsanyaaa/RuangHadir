@extends('layouts.admin')
@section('title', 'Jadwal Kerja — RuangHadir')
@section('content')
<x-admin.page-header title="Jadwal Kerja" subtitle="Penjadwalan karyawan per shift dan lokasi" />
<x-admin.flash />

<div class="grid grid-cols-1 xl:grid-cols-4 gap-6">
    <div class="xl:col-span-3 card p-5">
        <div id="calendar" class="min-h-[520px]">
            <p class="p-6 text-center text-on-surface-variant font-body text-body-md">Memuat kalender…</p>
        </div>
        @if(empty($events))
            <p class="mt-2 text-center text-on-surface-variant font-body text-label-md">Belum ada jadwal pada {{ $month }}. Tambahkan jadwal melalui formulir di samping.</p>
        @endif
    </div>

    <div class="flex flex-col gap-4">
        <form method="POST" action="{{ route('admin.schedules.store') }}" class="card p-5 flex flex-col gap-3">
            @csrf
            <h2 class="font-headline text-title-md text-on-surface">Tambah Jadwal</h2>
            @if($errors->any())<div class="alert alert-error"><span>{{ $errors->first() }}</span></div>@endif
            <label class="flex flex-col gap-1.5"><span class="field-label">Karyawan</span>
                <select name="employee_id" class="select" required><option value="">- Pilih -</option>@foreach($employees as $e)<option value="{{ $e->id }}">{{ $e->full_name }}</option>@endforeach</select>
            </label>
            <label class="flex flex-col gap-1.5"><span class="field-label">Shift</span>
                <select name="shift_id" class="select" required><option value="">- Pilih -</option>@foreach($shifts as $s)<option value="{{ $s->id }}">{{ $s->shift_name }} ({{ $s->time_range }})</option>@endforeach</select>
            </label>
            <label class="flex flex-col gap-1.5"><span class="field-label">Lokasi</span>
                <select name="work_location_id" class="select" required><option value="">- Pilih -</option>@foreach($locations as $l)<option value="{{ $l->id }}">{{ $l->location_name }}</option>@endforeach</select>
            </label>
            <label class="flex flex-col gap-1.5"><span class="field-label">Tanggal Kerja</span><input type="date" name="work_date" class="input" required></label>
            <button class="btn btn-primary btn-block">Simpan Jadwal</button>
            <p class="field-hint">Jadwal yang tumpang tindih otomatis ditolak.</p>
        </form>

        <div class="card p-5">
            <h2 class="font-headline text-title-md text-on-surface mb-2">Jadwal Terdaftar ({{ $month }})</h2>
            <ul class="divide-y divide-outline-variant/60 max-h-64 overflow-y-auto">
                @forelse($schedules as $s)
                    <li class="py-2 flex items-center justify-between gap-2">
                        <div class="flex flex-col min-w-0">
                            <span class="font-label text-label-md text-on-surface truncate">{{ $s->employee->full_name }}</span>
                            <span class="font-body text-label-sm text-on-surface-variant">{{ $s->work_date->translatedFormat('j M') }} • {{ $s->shift->shift_name }}</span>
                        </div>
                        <form method="POST" action="{{ route('admin.schedules.destroy', $s) }}" onsubmit="return confirm('Batalkan jadwal ini?')">@csrf @method('DELETE')<button class="text-error" title="Batalkan"><span class="material-symbols-outlined" style="font-size: 18px;">cancel</span></button></form>
                    </li>
                @empty
                    <li class="py-2 text-on-surface-variant text-label-md">Belum ada jadwal.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (function () {
        const el = document.getElementById('calendar');
        if (!el || !window.FullCalendar) return;
        const { Calendar, dayGridPlugin, interactionPlugin } = window.FullCalendar;
        const calendar = new Calendar(el, {
            plugins: [dayGridPlugin, interactionPlugin],
            initialView: 'dayGridMonth',
            headerToolbar: { left: 'prev,next today', center: 'title', right: '' },
            height: 520,
            events: @json($events),
        });
        calendar.render();
    })();
</script>
@endpush