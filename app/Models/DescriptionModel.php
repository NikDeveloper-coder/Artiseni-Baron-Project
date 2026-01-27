<?php

namespace App\Models;

use CodeIgniter\Model;

class DescriptionModel extends Model
{
    protected $table = 'description_detail';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'section_id',
        'title',
        'description',
        'title_color',
        'text_color',
        'background_color',
    ];


}
