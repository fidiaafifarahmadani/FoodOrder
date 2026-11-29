<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    public function index()
    {
        $details = OrderDetail::with(['order', 'menu'])->latest()->get();

        return view('order_details.index', compact('details'));
    }

    public function create()
    {
        $orders = Order::all();
        $menus = Menu::where('tersedia', true)->get();

        return view('order_details.create', compact('orders', 'menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pesanan_id' => 'required|exists:orders,id',
            'id_menu' => 'required|exists:menus,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['subtotal'] = $data['jumlah'] * $data['harga'];

        OrderDetail::create($data);

        return redirect()->route('order-details.index')
            ->with('success', 'Detail pesanan berhasil ditambahkan.');
    }

    public function destroy(OrderDetail $orderDetail)
    {
        $orderDetail->delete();

        return redirect()->route('order-details.index')
            ->with('success', 'Detail pesanan berhasil dihapus.');
    }
}