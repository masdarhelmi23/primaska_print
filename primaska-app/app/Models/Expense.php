<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    // Tambahkan ini agar bisa input data ke database
    protected $fillable = [
        'expense_date',
        'description',
        'amount',
        'category'
    ];
}