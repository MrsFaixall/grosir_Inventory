<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReturnLog extends Model
{
    use HasFactory;

    // Use returns table because return is a reserved keyword in PHP
    protected $table = 'returns';

    protected $fillable = [
        'return_number',
        'type', // 'to_supplier' or 'from_customer'
        'supplier_id',
        'sale_id',
        'total_price',
        'user_id',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
    ];

    public function details()
    {
        return $this->hasMany(ReturnDetail::class, 'return_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
