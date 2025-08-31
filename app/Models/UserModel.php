<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table      = 'user_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = ['email', 'password'];
}
