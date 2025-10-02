<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table      = 'packages';
    protected $primaryKey = 'package_id';
    protected $allowedFields = [
        'package_name', 'description', 'price_per_person', 'image_url',
        'admin_id', 'vendor_id', 'created_at', 'updated_at','status'
    ];

    public function getByVendor($vendor_id)
    {
        return $this->where('vendor_id', $vendor_id)->findAll();
    }
}
