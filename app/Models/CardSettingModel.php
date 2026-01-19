<?php

namespace App\Models;

use CodeIgniter\Model;

class CardSettingModel extends Model
{
    protected $table      = 'card_settings';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'section_id','title','title_color', 'section_bg_type', 'section_bg', 'icon', 'created_at', 'updated_at'
    ];

}
