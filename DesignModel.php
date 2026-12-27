<?php

namespace App\Models;

use CodeIgniter\Model;

class DesignModel extends Model
{
    protected $table          = 'designs';
    protected $allowedFields  = ['name', 'category', 'price', 'duration', 'description', 'image'];
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true; // riwayat pesanan tetap utuh saat desain dihapus
}
