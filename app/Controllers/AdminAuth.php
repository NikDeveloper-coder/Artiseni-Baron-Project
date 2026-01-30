<?php

namespace App\Controllers;
use App\Models\AdminModels;

class AdminAuth extends BaseController
{
    // Show admin login page
    public function login()
    {
        return view('admin/admin_login');
    }

    public function authenticate()
    {
        $session = session();
        $adminModel = new AdminModels();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $adminModel->where('email', $email)->first();

        if (!$admin) {
            // Redirect back if email not found
            return redirect()->back()->with('error', 'Email not found')->withInput();
        }

        if (password_verify($password, $admin['password'])) {
            // Set session data on successful login
            $session->set([
                'admin_id' => $admin['admin_id'],
                'admin_name' => $admin['full_name'],
                'isAdminLoggedIn' => true
            ]);

            // Redirect to admin dashboard
            return redirect()->to('/admin/dashboard');
        } else {
            // Redirect back if password is incorrect
            return redirect()->back()->with('error', 'Invalid password')->withInput();
        }
    }

    // Logout admin
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/admin/login');
    }
}
