<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

class Designs extends BaseController
{
    public function index()
    {
        return view('admin/designs', ['designs' => model('DesignModel')->orderBy('id')->findAll()]);
    }

    public function create()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        model('DesignModel')->find($id) ?? throw PageNotFoundException::forPageNotFound();

        return $this->save($id);
    }

    private function save(?int $id)
    {
        $rules = [
            'name'        => ['label' => 'Nama desain', 'rules' => 'required|max_length[80]'],
            'category'    => ['label' => 'Kategori', 'rules' => 'required|in_list[' . implode(',', CATEGORIES) . ']'],
            'price'       => ['label' => 'Harga', 'rules' => 'required|is_natural_no_zero|less_than[100000000]'],
            'duration'    => ['label' => 'Durasi', 'rules' => 'required|is_natural_no_zero|less_than[600]'],
            'description' => ['label' => 'Deskripsi', 'rules' => 'permit_empty|max_length[500]'],
        ];
        $file   = $this->request->getFile('photo');
        $upload = $file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE;
        if ($upload || $id === null) {
            $rules['photo'] = ['label' => 'Foto desain', 'rules' => 'uploaded[photo]|is_image[photo]|mime_in[photo,image/jpeg,image/png]|ext_in[photo,jpg,jpeg,png]|max_size[photo,5120]'];
        }
        if (! $this->validate($rules)) {
            return redirect()->to('/admin/desain')->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = array_intersect_key($this->validator->getValidated(), array_flip(['name', 'category', 'price', 'duration', 'description']));
        if ($upload) {
            $name = $file->getRandomName();
            $file->move(FCPATH . 'uploads/designs', $name);
            $data['image'] = $name;
        }
        $model = model('DesignModel');
        $id === null ? $model->insert($data) : $model->update($id, $data);

        return redirect()->to('/admin/desain')->with('success', $id === null ? 'Desain dipublikasikan.' : 'Desain diperbarui.');
    }

    public function delete(int $id)
    {
        model('DesignModel')->delete($id);

        return redirect()->to('/admin/desain')->with('success', 'Desain dihapus dari katalog.');
    }
}
