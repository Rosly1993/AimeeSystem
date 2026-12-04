<?php

namespace App\Controllers;

use App\Models\UserModel;

class UserController extends BaseController
{
    public function index()
    {
        $roleFilter = $this->request->getGet('role');
        $userModel  = new UserModel();

        if ($roleFilter && in_array($roleFilter, ['admin', 'registrar', 'accounting', 'teacher', 'student'])) {
            $userModel->where('role', $roleFilter);
        }

        return view('users/index', [
            'title'      => 'User Accounts & Roles',
            'users'      => $userModel->orderBy('id', 'DESC')->findAll(),
            'roleFilter' => $roleFilter,
        ]);
    }

    public function store()
    {
        $rules = [
            'full_name' => 'required|max_length[150]',
            'username'  => 'required|min_length[3]|max_length[50]|is_unique[users.username]',
            'password'  => 'required|min_length[6]',
            'role'      => 'required|in_list[admin,registrar,accounting,teacher,student]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        (new UserModel())->save([
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'username'  => trim((string) $this->request->getPost('username')),
            'email'     => trim((string) $this->request->getPost('email')) ?: null,
            'password'  => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'      => $this->request->getPost('role'),
            'is_active' => 1,
        ]);

        return redirect()->to('/users')->with('success', 'User account created successfully.');
    }

    public function toggleStatus($id)
    {
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'You cannot deactivate your own active admin account.');
        }

        $model = new UserModel();
        $user  = $model->find($id);

        if ($user) {
            $model->update($id, ['is_active' => $user['is_active'] ? 0 : 1]);
        }

        return redirect()->to('/users')->with('success', 'User account status updated.');
    }

    public function resetPassword($id)
    {
        $newPassword = (string) $this->request->getPost('new_password');
        if (strlen($newPassword) < 6) {
            return redirect()->back()->with('error', 'New password must be at least 6 characters.');
        }

        (new UserModel())->update($id, [
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/users')->with('success', 'Password reset successfully.');
    }
}