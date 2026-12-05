@php
    $nav = [
        ['route' => 'employee.dashboard', 'icon' => 'home', 'label' => 'Beranda'],
        ['route' => 'employee.history', 'icon' => 'calendar_month', 'label' => 'Riwayat'],
        ['route' => 'employee.attendance', 'icon' => 'fingerprint', 'label' => 'Absensi', 'fab' => true],
        ['route' => 'employee.schedule', 'icon' => 'schedule', 'label' => 'Jadwal'],
        ['route' => 'employee.profile', 'icon' => 'person', 'label' => 'Profil'],
    ];
@endphp
<nav aria-label="Navigasi utama karyawan" class="bottom-nav">
    <ul>
        @foreach ($nav as $item)
            <li @if($item['fab'] ?? false) class="flex justify-center" @endif>
                <a href="{{ route($item['route']) }}"
                   @if(request()->routeIs($item['route'])) aria-current="page" @endif
                   @if($item['fab'] ?? false) class="flex flex-col items-center -mt-5" @else class="bottom-nav-item" @endif>
                    @if($item['fab'] ?? false)
                        <span class="bottom-nav-fab">
                            <span class="material-symbols-outlined" style="font-size: 24px;">{{ $item['icon'] }}</span>
                        </span>
                        <span class="font-label text-label-md mt-0.5 {{ request()->routeIs($item['route']) ? 'text-primary' : 'text-primary' }}">{{ $item['label'] }}</span>
                    @else
                        <span class="material-symbols-outlined" style="font-size: 22px;">{{ $item['icon'] }}</span>
                        <span class="font-label text-label-md">{{ $item['label'] }}</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>
</nav>