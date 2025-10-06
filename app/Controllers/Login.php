<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class Login extends BaseController
{
    public function login()
    {
        return view('main'); // Load main page with modal
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new CustomerModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && $password == $user['password']) {
            $session->set([
                'user_id'   => $user['customer_id'],
                'email'     => $user['email'],
                'full_name' => $user['full_name'],
                'logged_in' => true
            ]);
            return redirect()->to('/'); // refresh main page
        } else {
            $session->setFlashdata('error', 'Invalid email or password');
            return redirect()->back();
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
