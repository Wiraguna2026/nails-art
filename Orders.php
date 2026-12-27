<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orders extends BaseController
{
    public function index()
    {
        $q      = mb_substr(trim((string) $this->request->getGet('q')), 0, 50);
        $status = (string) $this->request->getGet('status');
        $status = isset(STATUSES[$status]) ? $status : '';

        $model = model('OrderModel')->detailed();
        if ($status !== '') {
            $model->where('status', $status);
        }
        if ($q !== '') {
            $model->groupStart()->like('users.name', $q)->orLike('orders.design_name', $q);
            if (preg_match('/(\d+)$/', $q, $m)) {
                $model->orWhere('orders.id', (int) $m[1]);
            }
            $model->groupEnd();
        }

        return view('admin/orders', [
            'orders' => $model->orderBy('orders.id', 'DESC')->paginate(15),
            'pager'  => $model->pager,
            'q'      => $q,
            'status' => $status,
        ]);
    }

    public function status(int $id)
    {
        $model = model('OrderModel');
        $order = $model->find($id) ?? throw PageNotFoundException::forPageNotFound();
        $new   = (string) $this->request->getPost('status');
        $back  = $this->request->getPost('back') === 'dashboard' ? '/admin' : '/admin/pesanan';

        if (! isset(STATUSES[$new])) {
            return redirect()->to($back)->with('error', 'Status tidak dikenal.');
        }
        $model->update($order['id'], [
            'status'        => $new,
            'reject_reason' => $new === 'ditolak' ? mb_substr(trim((string) $this->request->getPost('reason')), 0, 200) : null,
        ]);

        return redirect()->to($back)->with('success', 'Status ' . order_code($id) . ' menjadi ' . STATUSES[$new] . '.');
    }
}
