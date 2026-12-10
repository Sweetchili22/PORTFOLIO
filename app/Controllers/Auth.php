<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    /** Failed attempts allowed per IP address per minute. */
    private const MAX_ATTEMPTS = 5;

    public function login(): RedirectResponse|string
    {
        if (session()->get('user_id')) {
            return redirect()->to(site_url('admin'));
        }

        return view('auth/login');
    }

    public function attempt(): RedirectResponse
    {
        $throttleKey = 'login-' . md5($this->request->getIPAddress());

        if (! service('throttler')->check($throttleKey, self::MAX_ATTEMPTS, MINUTE)) {
            return redirect()->back()->withInput()
                ->with('error', 'Too many login attempts. Please wait a minute and try again.');
        }

        if (! $this->validate(['username' => 'required|max_length[50]', 'password' => 'required|max_length[255]'])) {
            return redirect()->back()->withInput()->with('error', 'Enter your username and password.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $user     = model(UserModel::class)->findByUsername($username);

        if ($user === null || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Incorrect username or password.');
        }

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            model(UserModel::class)->update($user['id'], ['password_hash' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        $intended = session()->get('redirect_after_login');

        // New session ID on login prevents session fixation.
        session()->regenerate(true);
        session()->remove('redirect_after_login');
        session()->set(['user_id' => (int) $user['id'], 'username' => $user['username']]);

        $target = is_string($intended) && str_starts_with($intended, site_url('admin')) ? $intended : site_url('admin');

        return redirect()->to($target)->with('success', 'Welcome back, ' . $user['username'] . '!');
    }

    public function logout(): RedirectResponse
    {
        session()->remove(['user_id', 'username']);
        session()->regenerate(true);

        return redirect()->to(site_url('login'))->with('success', 'You have been logged out.');
    }
}
