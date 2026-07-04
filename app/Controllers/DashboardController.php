<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\IncomeModel;
use App\Models\ExpenseModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $incomeModel = new IncomeModel();
        $expenseModel = new ExpenseModel();
        $categoryModel = new \App\Models\CategoryModel();
        
        $userId = session()->get('id');

        // 1. Hitung Total & Saldo
        $totalIncome = $incomeModel->selectSum('amount')->where('user_id', $userId)->first()['amount'] ?? 0;
        $totalExpense = $expenseModel->selectSum('amount')->where('user_id', $userId)->first()['amount'] ?? 0;
        $currentBalance = $totalIncome - $totalExpense;

        // 2. Ambil Daftar Kategori (Buat Modal)
        $incomeCats = $categoryModel->where('user_id', $userId)->where('type', 'income')->findAll();
        $expenseCats = $categoryModel->where('user_id', $userId)->where('type', 'expense')->findAll();

        // 3. AMBIL 5 TRANSAKSI TERAKHIR (BARU)
        // Kita join sama tabel kategori biar muncul nama kategorinya (misal: Gaji, Makan)
        $recentIncomes = $incomeModel->select('incomes.*, categories.name as category_name')
                                     ->join('categories', 'categories.id = incomes.category_id')
                                     ->where('incomes.user_id', $userId)
                                     ->orderBy('transaction_date', 'DESC')
                                     ->orderBy('created_at', 'DESC') // Urutkan dari yang terbaru
                                     ->findAll(5);

        $recentExpenses = $expenseModel->select('expenses.*, categories.name as category_name')
                                     ->join('categories', 'categories.id = expenses.category_id')
                                     ->where('expenses.user_id', $userId)
                                     ->orderBy('transaction_date', 'DESC')
                                     ->orderBy('created_at', 'DESC')
                                     ->findAll(5);

        $data = [
            'title' => 'Dashboard Utama',
            'income' => $totalIncome,
            'expense' => $totalExpense,
            'balance' => $currentBalance,
            'userName' => session()->get('name'),
            'income_categories' => $incomeCats,
            'expense_categories' => $expenseCats,
            // Kirim data transaksi terbaru ke View
            'recent_incomes' => $recentIncomes,
            'recent_expenses' => $recentExpenses
        ];

        return view('dashboard/index', $data);
    }
}