<?php

namespace App\Models;
use CodeIgniter\Model;

class PageModel extends Model
{
    protected $table = 'pages';
    protected $allowedFields = ['title', 'layout_json'];
}
