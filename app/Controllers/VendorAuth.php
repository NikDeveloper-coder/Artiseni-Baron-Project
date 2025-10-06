<?php

namespace App\Controllers;
use App\Models\VendorModel;

class VendorAuth extends BaseController
{
    // Show registration form
    public function register()
    {
        return view('vendor/vendor_register');
    }

    // Handle registration form submission
    public function store()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'vendor_name' => 'required',
            'email' => 'required|valid_email|is_unique[vendors.email]',
            'password' => 'required|min_length[6]',
            'phone_number' => 'required',
            'address' => 'required'
        ]);

        if(!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $vendorModel = new VendorModel();

        // Upload profile picture
        $profilePic = $this->request->getFile('profile_picture');
        $profilePicName = null;
        if($profilePic && $profilePic->isValid()) {
            $profilePicName = $profilePic->getRandomName();
            $profilePic->move('uploads/vendors/', $profilePicName);
        }

        // Save vendor
        $vendorModel->insert([
            'vendor_name' => $this->request->getPost('vendor_name'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'phone_number' => $this->request->getPost('phone_number'),
            'address' => $this->request->getPost('address'),
            'profile_picture' => $profilePicName,
            'description' => $this->request->getPost('description'),
            'status' => 'pending_verification',
            'created_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/vendor/login')->with('success', 'Registration successful! Please wait for admin verification.');
    }

    // Show login form
    public function login()
    {
        return view('vendor/vendor_login');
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
            return redirect()->to('vendor-package/create');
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
