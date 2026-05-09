<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'unit', 'price', 'is_active', 'price_reseller',];
}
