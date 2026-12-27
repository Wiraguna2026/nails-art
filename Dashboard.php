<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $orders = model('OrderModel');
        $month  = today_time()->format('Y-m');
        $monday = strtotime('monday this week', strtotime(today_time()->toDateString()));

        $trend = [];
        foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $i => $label) {
            $trend[$label] = $orders->where('schedule_date', date('Y-m-d', strtotime("+{$i} days", $monday)))
                ->where('status !=', 'ditolak')->countAllResults();
        }

        return view('admin/dashboard', [
            'pending' => $orders->detailed()->where('status', 'menunggu')->orderBy('schedule_date')->orderBy('schedule_time')->findAll(),
            'working' => $orders->whereIn('status', ['dikonfirmasi', 'diproses'])->countAllResults(),
            'revenue' => $orders->revenue($month),
            'month'   => month_name($month),
            'trend'   => $trend,
            'top'     => $orders->topDesigns($month, 1)[0] ?? null,
        ]);
    }
}
