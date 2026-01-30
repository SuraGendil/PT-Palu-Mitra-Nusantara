<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyOrderFixation extends Model
{
    use HasFactory;

    public function propertyOrder()
    {
        return $this->belongsTo(PropertyOrder::class);
    }
}
