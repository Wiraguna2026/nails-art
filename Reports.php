<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Reports extends BaseController
{
    public function index()
    {
        $model  = model('OrderModel');
        $period = $this->period();
        $now    = $model->revenue($period);
        $prev   = $model->revenue(date('Y-m', strtotime($period . '-01 -1 month')));

        // Pekan 1: tgl 1-7, pekan 2: 8-14, pekan 3: 15-21, pekan 4: 22-akhir bulan.
        $weeks = [1 => 0, 0, 0, 0];
        foreach ($model->inMonth($period)->where('status', 'selesai')->findAll() as $o) {
            $weeks[min(4, intdiv((int) substr($o['schedule_date'], 8, 2) - 1, 7) + 1)] += $o['total'];
        }

        $months = array_unique(array_merge(
            [today_time()->format('Y-m')],
            array_map(static fn ($o) => substr($o['schedule_date'], 0, 7), $model->select('schedule_date')->findAll())
        ));
        rsort($months);

        return view('admin/reports', [
            'period' => $period,
            'months' => $months,
            'now'    => $now,
            'growth' => $prev['total'] > 0 ? round(($now['total'] - $prev['total']) / $prev['total'] * 100) : null,
            'weeks'  => $weeks,
            'top'    => $model->topDesigns($period),
        ]);
    }

    public function export()
    {
        $period = $this->period();
        $out    = fopen('php://temp', 'r+');
        // Cegah teks dianggap rumus oleh Excel (CSV injection).
        $safe = static fn ($v) => preg_match('/^[=+\-@\t\r]/', (string) $v) ? "'" . $v : $v;

        fputcsv($out, ['ID pesanan', 'Tanggal', 'Jam', 'Pelanggan', 'Desain', 'Layanan', 'Status', 'Total'], ',', '"', '');
        foreach (model('OrderModel')->detailed()->inMonth($period)->orderBy('schedule_date')->findAll() as $o) {
            fputcsv($out, array_map($safe, [order_code($o['id']), $o['schedule_date'], $o['schedule_time'], $o['customer'],
                $o['design_name'], service_name($o['service']), STATUSES[$o['status']], $o['total']]), ',', '"', '');
        }
        rewind($out);

        return $this->response->download("laporan-orbit-{$period}.csv", "\xEF\xBB\xBF" . stream_get_contents($out));
    }

    private function period(): string
    {
        $p = (string) $this->request->getGet('periode');

        return preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $p) ? $p : today_time()->format('Y-m');
    }
}
