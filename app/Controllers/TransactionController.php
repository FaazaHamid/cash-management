<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\IncomeModel;
use App\Models\ExpenseModel;
use App\Models\CategoryModel;

class TransactionController extends BaseController
{
    // --- SIMPAN PEMASUKAN ---
    public function saveIncome()
    {
        $model = new IncomeModel();
        
        $data = [
            'user_id' => session()->get('id'),
            'amount' => $this->request->getPost('amount'),
            'category_id' => $this->request->getPost('category_id'),
            'transaction_date' => $this->request->getPost('date'),
            'description' => $this->request->getPost('description'),
        ];

        if($model->save($data)){
            return $this->response->setJSON(['status' => 'success', 'message' => 'Pemasukan berhasil disimpan!']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
        }
    }

    // --- SIMPAN PENGELUARAN ---
    public function saveExpense()
    {
        $model = new ExpenseModel();
        
        $data = [
            'user_id' => session()->get('id'),
            'amount' => $this->request->getPost('amount'),
            'category_id' => $this->request->getPost('category_id'),
            'transaction_date' => $this->request->getPost('date'),
            'description' => $this->request->getPost('description'),
        ];

        if($model->save($data)){
            return $this->response->setJSON(['status' => 'success', 'message' => 'Pengeluaran berhasil dicatat!']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data.']);
        }
    }

    // --- HALAMAN RIWAYAT (HISTORY) + FILTER ---
    public function history()
    {
        $incomeModel = new IncomeModel();
        $expenseModel = new ExpenseModel();
        $categoryModel = new CategoryModel();
        $userId = session()->get('id');

        // 1. Ambil Data Tanggal dari URL (Filter)
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        // 2. Siapkan Query Dasar
        $incomeQuery = $incomeModel->select('incomes.*, categories.name as category_name')
                                   ->join('categories', 'categories.id = incomes.category_id')
                                   ->where('incomes.user_id', $userId);
        
        $expenseQuery = $expenseModel->select('expenses.*, categories.name as category_name')
                                     ->join('categories', 'categories.id = expenses.category_id')
                                     ->where('expenses.user_id', $userId);

        // 3. Kalau User Milih Tanggal, Tambahin Filter ke Query
        if ($startDate && $endDate) {
            $incomeQuery->where('transaction_date >=', $startDate)
                        ->where('transaction_date <=', $endDate);
                        
            $expenseQuery->where('transaction_date >=', $startDate)
                         ->where('transaction_date <=', $endDate);
        }

        // 4. Jalankan Query
        $incomes = $incomeQuery->findAll();
        $expenses = $expenseQuery->findAll();

        // 5. Gabungin & Urutkan
        $transactions = [];
        foreach ($incomes as $inc) { $inc['type'] = 'income'; $transactions[] = $inc; }
        foreach ($expenses as $exp) { $exp['type'] = 'expense'; $transactions[] = $exp; }

        usort($transactions, function($a, $b) {
            return strtotime($b['transaction_date']) - strtotime($a['transaction_date']);
        });

        // 6. Ambil Kategori buat Modal Edit
        $incomeCats = $categoryModel->where('user_id', $userId)->where('type', 'income')->findAll();
        $expenseCats = $categoryModel->where('user_id', $userId)->where('type', 'expense')->findAll();

        $data = [
            'title' => 'Riwayat Transaksi',
            'transactions' => $transactions,
            'userName' => session()->get('name'),
            'income_categories' => $incomeCats,
            'expense_categories' => $expenseCats,
            // Kirim balik tanggal biar form-nya ga kereset
            'start_date' => $startDate,
            'end_date' => $endDate
        ];

        return view('transactions/history', $data);
    }

    // --- HAPUS TRANSAKSI ---
    public function delete($type, $id)
    {
        $userId = session()->get('id');
        
        if ($type == 'income') {
            $model = new IncomeModel();
        } elseif ($type == 'expense') {
            $model = new ExpenseModel();
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Tipe data ga jelas!']);
        }

        $check = $model->where('id', $id)->where('user_id', $userId)->first();
        
        if ($check) {
            $model->delete($id);
            return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil dihapus selamanya.']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        }
    }

    // --- AMBIL DATA (BUAT EDIT) ---
    public function getData($type, $id)
    {
        $userId = session()->get('id');
        if ($type == 'income') {
            $model = new IncomeModel();
        } else {
            $model = new ExpenseModel();
        }

        $data = $model->where('id', $id)->where('user_id', $userId)->first();
        
        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Data tidak ditemukan']);
        }
    }

    // --- UPDATE DATA ---
    public function update()
    {
        if (!$this->request->isAJAX()) return redirect()->back();

        $type = $this->request->getVar('edit_type');
        $id = $this->request->getVar('edit_id');
        
        if ($type == 'income') {
            $model = new IncomeModel();
        } else {
            $model = new ExpenseModel();
        }

        $model->update($id, [
            'amount' => $this->request->getVar('amount'),
            'category_id' => $this->request->getVar('category_id'),
            'transaction_date' => $this->request->getVar('date'),
            'description' => $this->request->getVar('description')
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Data berhasil diperbarui!']);
    }
}