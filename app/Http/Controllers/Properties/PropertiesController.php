<?php

namespace App\Http\Controllers\Properties;

use App\Http\Controllers\Controller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PropertiesController extends Controller
{
    public function index()
    {
        $properties = Property::all();

        return view('properties/properties', ['properties' => $properties]);
    }
}
