<?php

namespace App\Models;
use CodeIgniter\Model;

class BookingModels extends Model
{
    protected $table = 'bookingsv1';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'name',
        'email',
        'phone',
        'place_stay',
        'package',
        'date',
        'time',
        'adults',
        'children',
        'total',
        'status',
        'bill_id',
        'bill_url',
        'email_sent',
    ];

}
