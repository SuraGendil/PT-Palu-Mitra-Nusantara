<?php

namespace App\Http\Controllers\Dashboard;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\PropertyOrderFixation;

class PropertyOrderFixationController extends Controller
{
    
    public function index()
    {
        $fixations = PropertyOrderFixation::all();
        return view('dashboard/table-kesepakatan', compact('fixations'));
    }
}
