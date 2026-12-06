@php
    $menu = [
        ['route' => 'admin.dashboard', 'icon' => 'dashboard', 'label' => 'Dasbor Kehadiran', 'ability' => null],
        ['route' => 'admin.employees.index', 'icon' => 'group', 'label' => 'Data Karyawan', 'ability' => 'manageEmployees'],
        ['route' => 'admin.departments.index', 'icon' => 'account_tree', 'label' => 'Departemen', 'ability' => 'manageOrganization'],
        ['route' => 'admin.positions.index', 'icon' => 'work', 'label' => 'Jabatan', 'ability' => 'manageOrganization'],
        ['route' => 'admin.shifts.index', 'icon' => 'schedule', 'label' => 'Manajemen Shift', 'ability' => 'manageOrganization'],
        ['route' => 'admin.schedules.index', 'icon' => 'calendar_view_week', 'label' => 'Jadwal Kerja', 'ability' => 'manageSchedules'],
        ['route' => 'admin.attendance.index', 'icon' => 'fact_check', 'label' => 'Pantau Kehadiran', 'ability' => null],
        ['route' => 'admin.leave.index', 'icon' => 'event_note', 'label' => 'Persetujuan Izin', 'ability' => null],
        ['route' => 'admin.reports.index', 'icon' => 'bar_chart', 'label' => 'Laporan & Analitik', 'ability' => null],
        ['route' => 'admin.locations.index', 'icon' => 'location_on', 'label' => 'Lokasi Kerja', 'ability' => 'manageOrganization'],
        ['route' => 'admin.users.index', 'icon' => 'manage_accounts', 'label' => 'Manajemen Pengguna', 'ability' => 'manageUsers'],
        ['route' => 'admin.audit.index', 'icon' => 'history', 'label' => 'Log Audit', 'ability' => 'viewAudit'],
        ['route' => 'admin.settings.index', 'icon' => 'settings', 'label' => 'Pengaturan Sistem', 'ability' => 'manageSettings'],
    ];
    $menu = array_values(array_filter(
        $menu,
        fn ($item) => $item['ability'] === null || auth()->user()->can($item['ability'])
    ));
    $pendingLeave = \App\Models\LeaveRequest::where('approval_status', 'pending')->count();
    $unreadNotif = \App\Models\Notification::where('user_id', auth()->id())->whereNull('read_at')->count();
@endphp
<aside id="admin-sidebar" class="admin-sidebar">
    <div class="shrink-0">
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
                <button type="button" id="admin-close-btn" class="btn-icon ml-auto lg:hidden" aria-label="Tutup menu">
                    <span class="material-symbols-outlined" style="font-size: 20px;">close</span>
                </button>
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

    <div class="flex shrink-0 items-center gap-3 p-5 border-t border-outline-variant/60">
        <div class="w-10 h-10 rounded-full bg-primary-container text-primary flex items-center justify-center font-label text-label-lg shrink-0">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>
        <div class="flex flex-col min-w-0">
            <span class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name }}</span>
            <span class="font-label text-label-md text-on-surface-variant">{{ auth()->user()->role->label() }}</span>
        </div>
        <div class="ml-auto flex items-center gap-1">
            <a href="{{ route('admin.notifications') }}" class="btn-icon relative" aria-label="Notifikasi" title="Notifikasi">
                <span class="material-symbols-outlined" style="font-size: 20px;">notifications</span>
                @if($unreadNotif > 0)<span class="absolute top-1.5 right-1.5 min-w-4 h-4 px-1 rounded-full bg-secondary text-on-secondary font-label text-[10px] leading-4 text-center">{{ $unreadNotif > 9 ? '9+' : $unreadNotif }}</span>@endif
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-icon" aria-label="Keluar" title="Keluar">
                    <span class="material-symbols-outlined" style="font-size: 20px;">logout</span>
                </button>
            </form>
        </div>
    </div>
</aside>