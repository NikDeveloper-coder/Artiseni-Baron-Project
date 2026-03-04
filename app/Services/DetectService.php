<?php

namespace App\Services;

class DetectService
{
    public function checkByIp()
    {
    }

    public function checkByName($name)
    {
        $name = trim((string)$name);
        if ($name === '') {
            return service('response')->setJSON([
                'success' => false,
                'message' => 'Name is required.',
            ])->setStatusCode(400);
        }

        $dupKey = 'booking-name-' . strtolower($name);
        $cache  = cache();

        if ($cache->get($dupKey)) {
            return service('response')->setJSON([
                'success' => false,
                'message' => 'Duplicate booking detected. Please wait 1 minute before trying again.',
            ])->setStatusCode(409);
        }

        $cache->save($dupKey, 1, 60);

        return null; // ✅ explicit
    }
}
