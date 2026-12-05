<?php

use Illuminate\Support\Facades\Schedule;

// Rekonsiliasi ketidakhadiran berjalan tiap 30 menit.
// Absen keluar yang hilang menjadi "Belum Lengkap", dan karyawan
// terjadwal tanpa absen setelah shift berakhir menjadi "Tidak Hadir".
Schedule::command('attendance:reconcile')->everyThirtyMinutes()->withoutOverlapping();