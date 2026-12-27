<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

class Customer extends BaseController
{
    public function dashboard()
    {
        $user   = current_user();
        $orders = model('OrderModel')->detailed()->where('orders.user_id', $user['id'])
            ->whereIn('status', ['menunggu', 'dikonfirmasi', 'diproses'])
            ->orderBy('schedule_date')->orderBy('schedule_time')->findAll();

        return view('customer/dashboard', ['orders' => $orders, 'user' => $user]);
    }

    public function catalog()
    {
        $q        = mb_substr(trim((string) $this->request->getGet('q')), 0, 50);
        $category = (string) $this->request->getGet('kategori');
        $category = in_array($category, CATEGORIES, true) ? $category : '';

        $model = model('DesignModel');
        if ($category !== '') {
            $model->where('category', $category);
        }
        if ($q !== '') {
            $model->groupStart()->like('name', $q)->orLike('category', $q)->groupEnd();
        }

        return view('customer/catalog', ['designs' => $model->orderBy('id')->findAll(), 'q' => $q, 'category' => $category]);
    }

    public function design(int $id)
    {
        $design = model('DesignModel')->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return view('customer/design', ['design' => $design]);
    }

    public function history()
    {
        $orders = model('OrderModel')->detailed()->where('orders.user_id', current_user()['id'])
            ->orderBy('schedule_date', 'DESC')->orderBy('schedule_time', 'DESC')->findAll();
        $active = array_column(model('DesignModel')->findAll(), 'id');

        return view('customer/history', ['orders' => $orders, 'active' => $active]);
    }

    public function account()
    {
        return view('customer/account', ['user' => current_user()]);
    }

    public function updateAccount()
    {
        $id    = (int) current_user()['id'];
        $rules = [
            'name'    => ['label' => 'Nama lengkap', 'rules' => 'required|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => "required|valid_email|max_length[150]|is_unique[users.email,id,{$id}]"],
            'phone'   => ['label' => 'Nomor HP', 'rules' => 'required|regex_match[/^[0-9+ \-]{9,20}$/]'],
            'address' => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[255]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/akun')->withInput()->with('errors', $this->validator->getErrors());
        }
        $data          = $this->validator->getValidated();
        $data['email'] = strtolower($data['email']);
        model('UserModel')->update($id, $data);

        return redirect()->to('/akun')->with('success', 'Profil disimpan.');
    }

    public function updatePassword()
    {
        $user = current_user();
        if (! password_verify((string) $this->request->getPost('old_password'), $user['password_hash'])) {
            return redirect()->to('/akun')->with('error', 'Kata sandi lama salah.');
        }
        if (! $this->validate(['password' => ['label' => 'Kata sandi baru', 'rules' => 'required|min_length[8]|max_length[72]']])) {
            return redirect()->to('/akun')->with('errors', $this->validator->getErrors());
        }
        model('UserModel')->update($user['id'], ['password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)]);

        return redirect()->to('/akun')->with('success', 'Kata sandi diubah.');
    }
}
