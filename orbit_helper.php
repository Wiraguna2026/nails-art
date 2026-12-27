<?php

use CodeIgniter\I18n\Time;

const STATUSES = [
    'menunggu'     => 'Menunggu Konfirmasi',
    'dikonfirmasi' => 'Dikonfirmasi',
    'diproses'     => 'Diproses',
    'selesai'      => 'Selesai',
    'ditolak'      => 'Ditolak/Dibatalkan',
];
const CATEGORIES = ['Galaxy', 'French', 'Minimal'];
const MONTHS     = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

/** "Hari ini": bisa dikunci lewat orbit.demoDate di .env. */
function today_time(): Time
{
    $demo = env('orbit.demoDate');

    return $demo ? Time::parse($demo, 'Asia/Jakarta') : Time::now('Asia/Jakarta');
}

function rupiah($n): string
{
    return 'Rp' . number_format((int) $n, 0, ',', '.');
}

function month_name(string $ym): string
{
    [$y, $m] = explode('-', $ym);

    return MONTHS[(int) $m] . ' ' . $y;
}

function tanggal(string $date, bool $short = false): string
{
    $t     = strtotime($date);
    $month = MONTHS[(int) date('n', $t)];

    return date('j', $t) . ' ' . ($short ? substr($month, 0, 3) : $month) . ' ' . date('Y', $t);
}

function jam(string $time): string
{
    return str_replace(':', '.', substr($time, 0, 5));
}

function order_code($id): string
{
    return '#ON-' . $id;
}

function service_name(string $s): string
{
    return $s === 'home' ? 'Home service' : 'Studio';
}

function status_badge(string $s): string
{
    return '<span class="status status-' . esc($s, 'attr') . '">' . esc(STATUSES[$s] ?? $s) . '</span>';
}

function design_image(?string $file): string
{
    return base_url('uploads/designs/' . ($file ?: 'rose-orbit.jpg'));
}

function current_user(): ?array
{
    static $cache = [];
    $id = session('user_id');
    if (! $id) {
        return null;
    }

    return $cache[$id] ??= model('UserModel')->find($id);
}

function studio(): array
{
    return model('SettingModel')->allAsArray();
}
