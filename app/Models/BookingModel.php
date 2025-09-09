<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';      // Table name
    protected $primaryKey       = 'booking_id';    // Primary key

    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'package_id',
        'customer_id',
        'booking_date',
        'time_slot',
        'number_of_people',
        'status',
        'created_at',
        'updated_at'
    ];

    // Auto timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
