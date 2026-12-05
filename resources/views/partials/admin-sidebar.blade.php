@php
    $menu = [
        ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dasbor Kehadiran'],
        ['route' => 'admin.employees.index', 'icon' => 'group', 'label' => 'Data Karyawan'],
        ['route' => 'admin.departments.index', 'icon' => 'account_tree', 'label' => 'Departemen'],
        ['route' => 'admin.positions.index', 'icon' => 'work', 'label' => 'Jabatan'],
        ['route' => 'admin.shifts.index', 'icon' => 'schedule', 'label' => 'Manajemen Shift'],
        ['route' => 'admin.schedules.index', 'icon' => 'calendar_view_week', 'label' => 'Jadwal Kerja'],
        ['route' => 'admin.attendance.index', 'icon' => 'fact_check', 'label' => 'Pantau Kehadiran'],
        ['route' => 'admin.leave.index', 'icon' => 'event_note', 'label' => 'Persetujuan Izin'],
        ['route' => 'admin.reports.index', 'icon' => 'bar_chart', 'label' => 'Laporan & Analitik'],
        ['route' => 'admin.locations.index', 'icon' => 'location_on', 'label' => 'Lokasi Kerja'],
        ['route' => 'admin.users.index', 'icon' => 'manage_accounts', 'label' => 'Manajemen Pengguna'],
        ['route' => 'admin.audit.index', 'icon' => 'history', 'label' => 'Log Audit'],
        ['route' => 'admin.settings.index', 'icon' => 'settings', 'label' => 'Pengaturan Sistem'],
    ];
    $pendingLeave = \App\Models\LeaveRequest::where('approval_status', 'pending')->count();
@endphp
<aside class="admin-sidebar">
    <div>
        <x-ui.lipa-strip />
        <div class="p-5 flex flex-col gap-6">
            <div class="flex items-center gap-3 pb-4 border-b border-outline-variant/60">
                <div class="w-10 h-10 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
                    <x-ui.pinisi-logo class="w-6 h-6" />
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-md text-primary">RuangHadir</span>
                    <span class="font-label text-label-md text-on-surface-variant">Panel Admin HRD</span>
                </div>
            </div>

            <nav aria-label="Menu utama admin">
                <ul class="flex flex-col gap-1">
                    @foreach ($menu as $item)
                        @php $active = request()->routeIs($item['route']); @endphp
                        <li>
                            <a href="{{ route($item['route']) }}"
                               @if($active) aria-current="page" @endif
                               class="nav-item {{ $active ? 'nav-item-active' : '' }}">
                                <span class="material-symbols-outlined" style="font-size: 20px;">{{ $item['icon'] }}</span>
                                <span>{{ $item['label'] }}</span>
                                @if($item['route'] === 'admin.leave.index' && $pendingLeave > 0)
                                    <span class="ml-auto px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label text-label-md tabular-nums">{{ $pendingLeave }}</span>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </div>

    <div class="hidden lg:flex items-center gap-3 p-5 border-t border-outline-variant/60">
        <div class="w-10 h-10 rounded-full bg-primary-container text-primary flex items-center justify-center font-label text-label-lg shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="flex flex-col min-w-0">
            <span class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name }}</span>
            <span class="font-label text-label-md text-on-surface-variant">{{ auth()->user()->role->label() }}</span>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="ml-auto">
            @csrf
            <button type="submit" class="btn-icon" aria-label="Keluar" title="Keluar">
                <span class="material-symbols-outlined" style="font-size: 20px;">logout</span>
            </button>
        </form>
    </div>
</aside>