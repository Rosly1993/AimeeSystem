<?php

namespace App\Controllers;

use App\Models\UserModel;

class ProfileController extends BaseController
{
    public function index()
    {
        $user = (new UserModel())->find((int) session()->get('user_id'));

        return view('profile/index', [
            'title' => 'My Profile & Security',
            'user'  => $user,
        ]);
    }

    public function updatePhoto()
    {
        $rules = [
            'profile_image' => [
                'label' => 'Profile Photo',
                'rules' => 'uploaded[profile_image]|is_image[profile_image]|mime_in[profile_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[profile_image,2048]',
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $file   = $this->request->getFile('profile_image');
        $userId = (int) session()->get('user_id');

        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/avatars';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $userModel = new UserModel();
            $user      = $userModel->find($userId);

            // Delete old avatar file if it exists
            if (! empty($user['profile_image']) && is_file(FCPATH . $user['profile_image'])) {
                @unlink(FCPATH . $user['profile_image']);
            }

            $newName      = 'avatar_' . $userId . '_' . $file->getRandomName();
            $file->move($uploadDir, $newName);
            $relativePath = 'uploads/avatars/' . $newName;

            $userModel->update($userId, ['profile_image' => $relativePath]);
            session()->set('profile_image', $relativePath);

            return redirect()->to('/profile')->with('success', 'Profile photo updated.');
        }

        return redirect()->back()->with('error', 'Unable to upload image.');
    }

    public function updateInfo()
    {
        $userId = (int) session()->get('user_id');
        $rules  = [
            'full_name' => 'required|max_length[150]',
            'email'     => 'permit_empty|valid_email|max_length[150]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $fullName = trim((string) $this->request->getPost('full_name'));
        $email    = trim((string) $this->request->getPost('email')) ?: null;

        (new UserModel())->update($userId, [
            'full_name' => $fullName,
            'email'     => $email,
        ]);

        session()->set('full_name', $fullName);

        return redirect()->to('/profile')->with('success', 'Profile details updated.');
    }

    public function changePassword()
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[6]',
            'confirm_password' => 'required|matches[new_password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $userId    = (int) session()->get('user_id');
        $userModel = new UserModel();
        $user      = $userModel->find($userId);

        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Your current password is incorrect.');
        }

        $userModel->update($userId, [
            'password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to('/profile')->with('success', 'Password changed successfully.');
    }
}