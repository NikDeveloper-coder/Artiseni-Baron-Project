<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorModel extends Model
{
    protected $table      = 'vendors';
    protected $primaryKey = 'vendor_id';
    protected $allowedFields = [
        'vendor_name', 'email', 'password', 'phone_number',
        'address', 'profile_picture', 'description', 'status',
        'created_at', 'updated_at'
    ];

    public function login($email, $password)
    {
        return $this->where(['email' => $email, 'password' => $password, 'status' => 'active'])
                    ->first();
    }
}
