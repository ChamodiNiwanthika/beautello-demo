<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductOutStock extends Model
{
    use HasFactory;
    protected $primaryKey = 'product_out_stock_id';
}
