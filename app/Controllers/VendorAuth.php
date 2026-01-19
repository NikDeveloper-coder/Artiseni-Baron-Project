<?php

namespace App\Controllers;

use App\Models\VendorModel;

class VendorAuth extends BaseController
{

    // Show login form
    public function login()
    {
        return view('vendor/login');
    }

    // Handle login form submission
    public function authenticate()
    {
        $session = session();
        $vendorModel = new VendorModel();

        $email = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $vendor = $vendorModel->where('email', $email)->first();

        // ✅ 1) handle email not found
        if (!$vendor) {
            return redirect()->back()
                ->with('error', 'Invalid email or password')
                ->withInput();
        }

        // ✅ 2) check password
        if ($vendor['password'] !== $password) {
            return redirect()->back()
                ->with('error', 'Invalid email or password')
                ->withInput();
        }

        // ✅ 3) check verified
        if ($vendor['status'] !== 'verified') {
            return redirect()->back()
                ->with('error', 'Your account is not verified by admin yet.')
                ->withInput();
        }


        $session->set([
            'vendor_id'   => $vendor['vendor_id'],
            'vendor_name' => $vendor['vendor_name'],
            'isLoggedIn'  => true,
            'role'        => 'vendor',
        ]);

        return redirect()->to(base_url('vendor/dashboard'));
    }


    // Logout vendor
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/vendor/login');
    }
}
