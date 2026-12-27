<?php

namespace App\Controllers;

use App\Libraries\Schedule;

class Booking extends BaseController
{
    public function form(string $service)
    {
        $designs = model('DesignModel')->orderBy('id')->findAll();
        if ($designs === []) {
            return redirect()->to('/katalog')->with('error', 'Belum ada desain yang bisa dipesan.');
        }

        $selected = (int) (old('design_id') ?: $this->request->getGet('desain') ?: $designs[0]['id']);
        $duration = (int) (array_column($designs, 'duration', 'id')[$selected] ?? $designs[0]['duration']);

        // Tanggal bawaan: hari terdekat yang masih punya slot.
        $date = today_time()->addDays(1);
        for ($i = 0; $i < 14 && Schedule::slots($date->toDateString(), $duration) === []; $i++) {
            $date = $date->addDays(1);
        }

        return view('customer/booking', [
            'service'  => $service,
            'designs'  => $designs,
            'selected' => $selected,
            'date'     => old('date') ?: $date->toDateString(),
            'min'      => today_time()->toDateString(),
            'max'      => today_time()->addDays(60)->toDateString(),
            'user'     => current_user(),
            'studio'   => studio(),
        ]);
    }

    /** JSON daftar jam kosong untuk tanggal tertentu. */
    public function slots()
    {
        $date = (string) $this->request->getGet('tanggal');

        $design = model('DesignModel')->find((int) $this->request->getGet('desain'));

        return $this->response->setJSON($design && $this->validDate($date) ? Schedule::slots($date, (int) $design['duration']) : []);
    }

    private function validDate(string $date): bool
    {
        return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) === 1
            && checkdate((int) substr($date, 5, 2), (int) substr($date, 8, 2), (int) substr($date, 0, 4))
            && $date >= today_time()->toDateString()
            && $date <= today_time()->addDays(60)->toDateString();
    }

    public function store(string $service)
    {
        $back  = '/booking/' . $service;
        $rules = [
            'design_id' => ['label' => 'Desain', 'rules' => 'required|is_natural_no_zero'],
            'date'      => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
            'time'      => ['label' => 'Jam', 'rules' => 'required'],
            'note'      => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[300]'],
        ];
        if ($service === 'home') {
            $rules['address'] = ['label' => 'Alamat', 'rules' => 'required|max_length[255]'];
            $rules['phone']   = ['label' => 'Nomor HP', 'rules' => 'required|regex_match[/^[0-9+ \-]{9,20}$/]'];
        }
        if (! $this->validate($rules)) {
            return redirect()->to($back)->withInput()->with('errors', $this->validator->getErrors());
        }

        $data   = $this->validator->getValidated();
        $design = model('DesignModel')->find($data['design_id']);
        if ($design === null || ! $this->validDate($data['date']) || ! in_array($data['time'], Schedule::slots($data['date'], (int) $design['duration']), true)) {
            return redirect()->to($back)->withInput()->with('error', 'Jadwal atau desain tidak tersedia. Pilih yang lain.');
        }

        // Harga dihitung di server, bukan dari form.
        $user      = current_user();
        $transport = $service === 'home' ? (int) studio()['transport'] : 0;
        $id        = model('OrderModel')->insert([
            'user_id'       => $user['id'],
            'design_id'     => $design['id'],
            'design_name'   => $design['name'],
            'service'       => $service,
            'price'         => $design['price'],
            'transport'     => $transport,
            'total'         => $design['price'] + $transport,
            'schedule_date' => $data['date'],
            'schedule_time' => $data['time'],
            'note'          => $data['note'] ?? '',
            'address'       => $data['address'] ?? null,
            'phone'         => $data['phone'] ?? $user['phone'],
            'status'        => 'menunggu',
        ]);

        return redirect()->to('/dashboard')->with('success', 'Booking ' . order_code($id) . ' terkirim. Menunggu konfirmasi studio.');
    }
}
