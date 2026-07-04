<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{

    // 2. TAMBAH KATEGORI BARU
    public function save()
    {
        $model = new CategoryModel();
        $userId = session()->get('id');
        $name = $this->request->getPost('name');
        $type = $this->request->getPost('type'); // 'income' atau 'expense'

        // Cek duplikat biar ga ada kategori kembar
        $exist = $model->where('user_id', $userId)->where('name', $name)->where('type', $type)->first();
        if ($exist) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kategori ini sudah ada!']);
        }

        $model->save([
            'user_id' => $userId,
            'name' => $name,
            'type' => $type
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan!']);
    }

    // 3. AMBIL DATA (BUAT EDIT)
    public function get($id)
    {
        $model = new CategoryModel();
        $data = $model->where('id', $id)->where('user_id', session()->get('id'))->first();
        return $this->response->setJSON($data);
    }

    // 4. UPDATE KATEGORI
    public function update()
    {
        $model = new CategoryModel();
        $id = $this->request->getPost('id');
        
        $model->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Nama kategori diubah!']);
    }

    // 5. HAPUS KATEGORI
    public function delete($id)
    {
        $model = new CategoryModel();
        $userId = session()->get('id');

        // Cek dulu punya sendiri bukan
        $check = $model->where('id', $id)->where('user_id', $userId)->first();

        if ($check) {
            $model->delete($id);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Kategori dihapus.']);
        }
        
        return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus.']);
    }
}