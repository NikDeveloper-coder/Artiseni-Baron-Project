<?php

namespace App\Models;

use CodeIgniter\Model;

class PackageModel extends Model
{
    protected $table      = 'packages';
    protected $primaryKey = 'package_id';
    protected $allowedFields = [
        'package_name', 'price','itinerary', 'what_included', 'locations'
    ];

}
