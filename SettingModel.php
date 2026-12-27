<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table            = 'settings';
    protected $primaryKey       = 'name';
    protected $useAutoIncrement = false;
    protected $allowedFields    = ['name', 'value'];

    public function allAsArray(): array
    {
        return array_column($this->findAll(), 'value', 'name');
    }

    public function put(array $data): void
    {
        foreach ($data as $name => $value) {
            $this->db->table($this->table)->replace(['name' => $name, 'value' => $value]);
        }
    }
}
