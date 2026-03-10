<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table      = 'packages';
    protected $primaryKey = 'package_id';
    protected $allowedFields = [
        'package_name', 'package_description', 'price','type_price','itinerary', 'what_included', 'locations','time', 'vendor_id', 'status'
    ];

}
