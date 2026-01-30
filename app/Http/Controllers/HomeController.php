<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class HomeController extends Controller
{

    public function index(request $request)
    {
        $properties = Property::all();

        return view('layouts/index', ['properties' => $properties]);
    }

    // public function Show()
    // {
    //     $properties = Property::all();

    //     return view('properties', ['properties' => $properties]);
    // }
}
