<?php namespace App\Models;

use CodeIgniter\Model;

class PhysicalBookingTokenModel extends Model
{
    protected $table = 'physical_booking_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = ['token', 'expires_at', 'used', 'created_at'];
    protected $useTimestamps = false;
}
