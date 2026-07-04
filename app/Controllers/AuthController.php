<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    // --------------------------------------------------------------------
    // 1. FITUR LOGIN (AJAX)
    // --------------------------------------------------------------------
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function processLogin()
    {
        // Cek apakah request ini AJAX?
        if ($this->request->isAJAX()) {
            $userModel = new UserModel();
            $email = $this->request->getVar('email');
            $password = $this->request->getVar('password');

            $user = $userModel->where('email', $email)->first();

            if ($user) {
                if (password_verify($password, $user['password'])) {
                    $sessData = [
                        'id' => $user['id'],
                        'name' => $user['name'],
                        'email' => $user['email'],
                        'role' => $user['role'],
                        'isLoggedIn' => true
                    ];
                    session()->set($sessData);

                    return $this->response->setJSON([
                        'status' => 'success',
                        'message' => 'Login Berhasil! Mengalihkan...',
                        'redirect' => base_url('dashboard')
                    ]);
                } else {
                    return $this->response->setJSON(['status' => 'error', 'message' => 'Password salah bro!']);
                }
            } else {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Email tidak terdaftar.']);
            }
        }
        // Kalau bukan AJAX (akses paksa lewat URL)
        return redirect()->back(); 
    }

    // --------------------------------------------------------------------
    // 2. FITUR REGISTER (YANG TADI MISSING/404)
    // --------------------------------------------------------------------
    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function processRegister()
    {
        $userModel = new UserModel();

        // Validasi input (GANTI KURUNG BIASA JADI KURUNG SIKU)
        if (!$this->validate([
            'name' => 'required|min_length[3]',        // <-- Pakai [3] bukan (3)
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[5]',    // <-- Pakai [5] bukan (5)
            'confpassword' => 'matches[password]'
        ])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Simpan data
        $userModel->save([
            'name' => $this->request->getVar('name'),
            'email' => $this->request->getVar('email'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'role' => 'user'
        ]);

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    }

    // --------------------------------------------------------------------
    // 3. FITUR LOGOUT
    // --------------------------------------------------------------------
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}