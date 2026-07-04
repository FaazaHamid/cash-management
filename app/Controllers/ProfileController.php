<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class ProfileController extends BaseController
{
    // 1. TAMPILKAN HALAMAN PROFIL
    public function index()
    {
        $model = new UserModel();
        $id = session()->get('id');
        
        $data = [
            'title' => 'Profil Saya',
            'user' => $model->find($id), // Ambil data user lengkap
            'userName' => session()->get('name')
        ];

        return view('profile/index', $data);
    }

    // 2. UPDATE NAMA & EMAIL
    public function update()
    {
        $model = new UserModel();
        $id = session()->get('id');

        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];

        // Update Database
        $model->update($id, $data);

        // Update Session biar nama di Navbar langsung berubah
        session()->set('name', $data['name']);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Profil berhasil diperbarui!']);
    }

    // 3. GANTI PASSWORD
    public function changePassword()
    {
        $model = new UserModel();
        $id = session()->get('id');
        
        $oldPass = $this->request->getPost('old_password');
        $newPass = $this->request->getPost('new_password');
        $confirmPass = $this->request->getPost('confirm_password');

        // Ambil data user buat cek password lama
        $user = $model->find($id);

        // 1. Cek Password Lama Benar Gak?
        if (!password_verify($oldPass, $user['password'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Password lama salah!']);
        }

        // 2. Cek Password Baru sama Konfirmasi cocok gak?
        if ($newPass != $confirmPass) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Konfirmasi password tidak cocok!']);
        }

        // 3. Cek Panjang Password (Minimal 6 karakter)
        if (strlen($newPass) < 6) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Password minimal 6 karakter!']);
        }

        // 4. Update Password Baru (Di-Hash dulu)
        $model->update($id, [
            'password' => password_hash($newPass, PASSWORD_DEFAULT)
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Password berhasil diganti!']);
    }
}