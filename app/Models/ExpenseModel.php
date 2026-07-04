<?php

namespace App\Models;

use CodeIgniter\Model;

class ExpenseModel extends Model
{
    protected $table            = 'expenses';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id', 'category_id', 'amount', 'description', 'transaction_date'];
    protected $useTimestamps    = true;
    
    // Fungsi bantuan buat ambil data per user
    public function getExpenseByUser($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
}