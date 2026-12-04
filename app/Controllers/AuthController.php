<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Please enter both username and password.');
        }

        $userModel = new UserModel();
        $username  = $this->request->getPost('username');
        $password  = $this->request->getPost('password');

        $user = $userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid username or password.');
        }

        if ((int) $user['is_active'] !== 1) {
            return redirect()->back()->with('error', 'Your account is deactivated. Contact the administrator.');
        }

      session()->set([
            'user_id'       => $user['id'],
            'username'      => $user['username'],
            'full_name'     => $user['full_name'],
            'role'          => $user['role'],
            'profile_image' => $user['profile_image'] ?? null,
            'isLoggedIn'    => true,
        ]);

        return redirect()->to('/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}