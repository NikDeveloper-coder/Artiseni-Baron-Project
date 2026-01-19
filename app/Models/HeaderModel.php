<?php

namespace App\Models;

use CodeIgniter\Model;

class HeaderModel extends Model
{
    protected $table            = 'header_table';     // table name
    protected $primaryKey       = 'id';   // primary key

    protected $useAutoIncrement = true;

    protected $allowedFields    = [

        'logo','title','navi_text','navi_link'
    ];

}
