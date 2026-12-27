<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    protected $table         = 'orders';
    protected $allowedFields = ['user_id', 'design_id', 'design_name', 'service', 'price', 'transport', 'total',
        'schedule_date', 'schedule_time', 'note', 'address', 'phone', 'status', 'reject_reason'];
    protected $useTimestamps = true;

    /** Pesanan beserta nama pelanggan dan foto desain. */
    public function detailed(): self
    {
        return $this->select('orders.*, users.name AS customer, designs.image')
            ->join('users', 'users.id = orders.user_id')
            ->join('designs', 'designs.id = orders.design_id', 'left');
    }

    public function inMonth(string $ym): self
    {
        $start = $ym . '-01';

        return $this->where('orders.schedule_date >=', $start)
            ->where('orders.schedule_date <=', date('Y-m-t', strtotime($start)));
    }

    /** Peringkat desain dari pesanan selesai pada satu bulan. */
    public function topDesigns(string $ym, int $limit = 3): array
    {
        return $this->inMonth($ym)
            ->select('orders.design_id, orders.design_name, designs.image, COUNT(*) AS jumlah')
            ->join('designs', 'designs.id = orders.design_id', 'left')
            ->where('status', 'selesai')
            ->groupBy('orders.design_id, orders.design_name, designs.image')
            ->orderBy('jumlah', 'DESC')
            ->findAll($limit);
    }

    public function revenue(string $ym): array
    {
        $row = $this->inMonth($ym)->where('status', 'selesai')
            ->select('COUNT(*) AS jumlah, COALESCE(SUM(total), 0) AS total')->first();

        return ['count' => (int) $row['jumlah'], 'total' => (int) $row['total']];
    }
}
