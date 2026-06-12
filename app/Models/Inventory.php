<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'productID',
        'salePrice',
        'purchasePrice',
        'incomingQuantity',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'productID');
    }
}
