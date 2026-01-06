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

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $vendor = $vendorModel->where('email', $email)->first();

        if ($vendor['password'] === $password) {

            if($vendor['status'] !== 'verified') {
                return redirect()->back()->with('error', 'Your account is not verified by admin yet.')->withInput();
            }

            $session->set([
                'vendor_id' => $vendor['vendor_id'],
                'vendor_name' => $vendor['vendor_name'],
                'isLoggedIn' => true
            ]);
            return redirect()->to('vendor/dashboard');
        } else {
            return redirect()->back()->with('error', 'Invalid email or password')->withInput();
        }
    }

    // Logout vendor
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/vendor/login');
    }
}
