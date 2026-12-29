<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        $user = session()->get('user');
        if (is_array($user) && ! empty($user['role'])) {
            return redirect()->to('/' . $user['role'] . '/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');
        $role     = trim((string) $this->request->getPost('role'));

        if ($username === '' || $password === '' || ! in_array($role, ['admin', 'kasir', 'owner'], true)) {
            return redirect()->back()->withInput()->with('error', 'Username, password, dan peran wajib diisi.');
        }

        $userModel = new UserModel();
        $user      = $userModel->findForLogin($username, $role);

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Username, password, atau peran tidak sesuai.');
        }

        session()->regenerate();
        session()->set('user', [
            'id'       => (int) $user['id'],
            'name'     => $user['name'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        return redirect()->to('/' . $user['role'] . '/dashboard');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'Anda telah keluar.');
    }
}
