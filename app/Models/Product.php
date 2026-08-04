<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'barcode',
        'name',
        'hpp',
        'price',
        'supplier_id',
        'stock',
    ];

    protected $casts = [
        'hpp' => 'decimal:2',
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
