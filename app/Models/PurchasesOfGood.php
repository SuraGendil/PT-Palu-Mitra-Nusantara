<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchasesOfGood extends Model
{
    use HasFactory;

    protected $fillable = [
        'goods_id',
        'user_id',
        'total_goods',
        'total_price',
        'description',
        'purchase_date',
    ];

    public function good()
    {
        return $this->belongsTo(Good::class, 'goods_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}