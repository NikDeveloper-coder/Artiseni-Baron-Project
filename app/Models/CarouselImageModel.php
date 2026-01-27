<?php

namespace App\Models;

use CodeIgniter\Model;

class CarouselImageModel extends Model
{
    protected $table = 'carousel_images';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'image_url',
        'alt_text',
        'is_active',
        'sort_order',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $returnType = 'array';
}
