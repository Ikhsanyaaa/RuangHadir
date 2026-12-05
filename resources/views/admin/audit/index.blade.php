@extends('layouts.admin')
@section('title', 'Log Audit — RuangHadir')
@section('content')
<x-admin.page-header title="Log Audit" subtitle="Jejak aktivitas penting sistem" />
<x-admin.flash />
<form method="GET" class="no-print flex gap-2 max-w-md">
    <input name="action" value="{{ $action }}" placeholder="Cari aksi (mis. attendance.correct)" class="input">
    <button class="btn btn-outline">Cari</button>
</form>
<div class="table-wrap">
    <table class="table-standard">
        <thead><tr><th>Waktu</th><th>Aktor</th><th>Aksi</th><th>Entitas</th><th>IP</th></tr></thead>
        <tbody>
            @forelse($logs as $log)
                <tr>
                    <td class="text-on-surface-variant whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->actor?->name ?? 'Sistem' }}</td>
                    <td><span class="badge badge-primary">{{ $log->action }}</span></td>
                    <td class="text-on-surface-variant">{{ $log->entity_type }} #{{ $log->entity_id }}</td>
                    <td class="font-mono text-mono-sm text-on-surface-variant">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-on-surface-variant py-6">Belum ada log audit.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="no-print">{{ $logs->links() }}</div>
@endsection