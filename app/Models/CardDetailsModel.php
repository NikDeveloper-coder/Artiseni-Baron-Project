<?php

namespace App\Models;

use CodeIgniter\Model;

class CardDetailsModel extends Model
{
    protected $table            = 'cards_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Allow the columns you listed
    protected $allowedFields = [
        'sort_order',
        'icon',
        'heading',
        'description',
        'card_bg',
        'text_color',
        'hover_bg',
        'hover_text',
        'aos',
        'aos_delay',
        'is_active',
    ];
}
