<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Register extends BaseController
{
    public function index()
    {
        return view('register'); // your Tailwind form page
    }

    public function store()
    {
        $userModel = new CustomerModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm-password');

        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match.');
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $userModel->insert([
            'email' => $email,
            'password' => $hashedPassword
        ]);

        return redirect()->to('/login')->with('success', 'Account created successfully! Please log in.');
    }
}
