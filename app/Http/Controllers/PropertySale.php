<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PropertyOrder;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PropertySaleController extends Controller
{
    public function store(Request $request)
    {
        // Validasi data input
        $validatedData = $request->validate([
            'user_name' => 'required|string|max:255',
            'property_id' => 'required|exists:properties,id',
            'order_datetime' => 'required|date',
            'payment_method' => 'required|in:cash,bank',
            'negotiation' => 'required|string|max:255',
        ]);

        // Ambil user_id berdasarkan nama (misalkan, Anda memiliki logika ini)
        // Sesuaikan logika ini dengan cara Anda menyimpan atau menghubungkan user_name dengan user_id
        $user = Auth::user();
        $userId = $user ? $user->id : null;

        // Simpan data ke dalam database
        PropertyOrder::create([
            'property_id' => $validatedData['property_id'],
            'user_id' => $userId, // Ambil user_id dari nama atau sesi saat ini
            'payment_method' => $validatedData['payment_method'],
            'order_datetime' => $validatedData['order_datetime'],
            'negotiation' => $validatedData['negotiation'],
        ]);

        // Redirect ke halaman tertentu dengan pesan sukses
        return redirect()->route('property.details', $validatedData['property_id'])->with('success', 'Pemesanan berhasil!');
    }
}
