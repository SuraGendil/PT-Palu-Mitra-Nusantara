<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    use HasFactory;
    
    protected $table = "properties";
    
    protected $fillable = [
        'name', 
        'image_dir', 
        'location', 
        'description', 
        'price', 
        'road', 
        'sertifikat', 
        'type', 
        'LT', 
        'LB', 
        'bed', 
        'bathroom', 
        'transportasi', 
        'rumah_makan',
        'rumah_sakit', 
        'pendidikan', 
        'lain_lain'
    ];
}

