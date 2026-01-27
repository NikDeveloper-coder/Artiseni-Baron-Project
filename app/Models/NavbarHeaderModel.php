<?php

namespace App\Models;

use CodeIgniter\Model;

class NavbarHeaderModel extends Model
{
    protected $table = 'navbar_header';
    protected $primaryKey = 'id';
    protected $allowedFields = ['brand_title', 'logo_url', 'video_url'];
    protected $useTimestamps = false;
}
