<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Transaction extends Model
{
    use HasFactory;
    protected $table = 'transactions';
    protected $fillable = [
        'no_penjualan', 'total_price', 'discount_type',
        'discount_value', 'tax_value', 'final_price', 'status'
    ];

    public function details()
        {
            return $this->hasMany(TransactionDetail::class, 'transaction_id', 'id');
        }

    

}
