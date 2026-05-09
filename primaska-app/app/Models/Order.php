<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    /**
     * Kolom yang boleh diisi melalui Mass Assignment.
     * Semua kolom yang ada di database harus didaftarkan di sini.
     */
    protected $fillable = [
        'order_id', 
        'customer_name', 
        'wa_number', 
        'product', 
        'material',    
        'finishing',   
        'width',       
        'height',      
        'quantity',    
        'status', 
        'pay_type',    
        'price', 
        'target_time', 
        'file_desain',
        'dp_amount',
        'description',   
        'design_fee'
    ];
}