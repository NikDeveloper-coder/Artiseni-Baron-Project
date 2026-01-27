<?php

namespace App\Models;

use CodeIgniter\Model;

class NavbarItemModel extends Model
{
    protected $table = 'navbar_items';
    protected $primaryKey = 'id';
    protected $allowedFields = ['text', 'link', 'sort_order'];
    protected $useTimestamps = false;
}
