<?php

namespace App\Models;

use CodeIgniter\Model;

class IncomeModel extends Model
{
    protected $table            = 'incomes';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['user_id', 'category_id', 'amount', 'description', 'transaction_date'];
    protected $useTimestamps    = true;

    // Kita butuh fungsi ini nanti buat laporan
    public function getIncomeByUser($userId)
    {
        return $this->where('user_id', $userId)->findAll();
    }
}