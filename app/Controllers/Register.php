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

        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $confirmPassword = $this->request->getPost('confirm-password');

        // Password check
        if ($password !== $confirmPassword) {
            return redirect()->back()->with('error', 'Passwords do not match.');
        }

        // Check duplicate email
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'Email already exists.');
        }

        // Check duplicate username
        if ($userModel->where('full_name', $username)->first()) {
            return redirect()->back()->with('error', 'Username already exists.');
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user
        $userModel->insert([
            'email' => $email,
            'password' => $hashedPassword,
            'full_name' => $username
        ]);

        return redirect()->to('/login')->with('success', 'Account created successfully! Please log in.');
    }

}


