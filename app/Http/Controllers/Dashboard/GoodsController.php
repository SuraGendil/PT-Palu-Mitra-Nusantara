<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Good;
use App\Models\PurchasesOfGood;
use App\Models\User;

class GoodsController extends Controller
{
    public function index()
    {
        $purchases = PurchasesOfGood::with('good', 'user')->get();
        return view('dashboard/table-barang', compact('purchases'));
    }

    public function create()
    {
        $goods = Good::all();
        $users = User::all();
        return view('dashboard/table-barang-form', compact('goods', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'goods_id' => 'required|exists:goods,id',
            'user_id' => 'required|exists:users,id',
            'total_goods' => 'required|integer|min:1',
            'total_price' => 'required|integer',
            'description' => 'required|string',
            'purchase_date' => 'required|date',
        ]);

        PurchasesOfGood::create($validated);

        return redirect()->route('dashboard.barang');
    }

    // Goods management functions
    public function goodsIndex()
    {
        $goods = Good::all();
        return view('dashboard/table-goods', compact('goods'));
    }

    public function goodsCreate()
    {
        return view('dashboard/table-goods-form');
    }

    public function goodsStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_price' => 'required|integer',
            'description' => 'required|string',
        ]);

        Good::create($validated);

        return redirect()->route('dashboard.goods.index');
    }

    public function goodsEdit($id)
    {
        $good = Good::findOrFail($id);
        return view('table-goods-form', compact('good'));
    }

    public function goodsUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'unit_price' => 'required|integer',
            'description' => 'required|string',
        ]);

        $good = Good::findOrFail($id);
        $good->update($validated);

        return redirect()->route('dashboard.goods.index');
    }

    public function goodsDestroy($id)
    {
        $good = Good::findOrFail($id);
        $good->delete();

        return redirect()->route('dashboard.goods.index');
    }
}
