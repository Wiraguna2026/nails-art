<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Business extends BaseController
{
    public function index()
    {
        return view('admin/business', ['s' => studio()]);
    }

    public function save()
    {
        $time  = 'required|regex_match[/^([01]\d|2[0-3]):[0-5]\d$/]';
        $rules = [
            'name'          => ['label' => 'Nama usaha', 'rules' => 'required|max_length[100]'],
            'email'         => ['label' => 'Email usaha', 'rules' => 'required|valid_email'],
            'whatsapp'      => ['label' => 'Nomor WhatsApp', 'rules' => 'required|max_length[30]'],
            'address'       => ['label' => 'Alamat studio', 'rules' => 'required|max_length[255]'],
            'weekday_open'  => ['label' => 'Jam buka Senin-Jumat', 'rules' => $time],
            'weekday_close' => ['label' => 'Jam tutup Senin-Jumat', 'rules' => $time],
            'weekend_open'  => ['label' => 'Jam buka Sabtu-Minggu', 'rules' => $time],
            'weekend_close' => ['label' => 'Jam tutup Sabtu-Minggu', 'rules' => $time],
            'areas'         => ['label' => 'Area layanan', 'rules' => 'required|max_length[500]'],
            'city'          => ['label' => 'Kota layanan', 'rules' => 'required|max_length[100]'],
            'transport'     => ['label' => 'Transport flat', 'rules' => 'required|is_natural|less_than[10000000]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/admin/usaha')->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->validator->getValidated();
        foreach (['weekday', 'weekend'] as $d) {
            if ($data[$d . '_close'] <= $data[$d . '_open']) {
                return redirect()->to('/admin/usaha')->withInput()->with('error', 'Jam tutup harus setelah jam buka.');
            }
        }
        model('SettingModel')->put($data);

        return redirect()->to('/admin/usaha')->with('success', 'Profil usaha, jam buka, dan area layanan disimpan.');
    }
}
