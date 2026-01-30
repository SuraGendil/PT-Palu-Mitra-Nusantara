<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Good extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'unit_price',
        'description',
    ];

    public function purchases()
    {
        return $this->hasMany(PurchaseOfGood::class);
    }
}