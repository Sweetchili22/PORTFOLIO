<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

/**
 * Lets the logged-in admin change their password.
 */
class Account extends BaseController
{
    public function edit(): string
    {
        return view('admin/account');
    }

    public function update(): RedirectResponse
    {
        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|min_length[8]|max_length[255]',
            'confirm_password' => 'required|matches[new_password]',
        ];
        $messages = [
            'confirm_password' => ['matches' => 'The new passwords do not match.'],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $users = model(UserModel::class);
        $user  = $users->find((int) session()->get('user_id'));

        if ($user === null || ! password_verify((string) $this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('errors', ['current_password' => 'Your current password is incorrect.']);
        }

        $users->update($user['id'], [
            'password_hash' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT),
        ]);

        return redirect()->to(site_url('admin/account'))->with('success', 'Password changed.');
    }
}
