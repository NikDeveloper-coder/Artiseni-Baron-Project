<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function login()
    {
        return view('login'); // your login view
    }

    public function attemptLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $session->set([
                    'user_id' => $user['id'],
                    'email'   => $user['email'],
                    'logged_in' => true
                ]);
                return redirect()->to('/dashboard'); // redirect after success
            } else {
                $session->setFlashdata('error', 'Invalid password');
                return redirect()->back();
            }
        } else {
            $session->setFlashdata('error', 'Email not found');
            return redirect()->back();
        }
    }
}
