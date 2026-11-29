<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('customer')->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();

        return view('orders.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:customers,id',
            'nomor_pesanan' => 'required|string|unique:orders,nomor_pesanan',
            'tanggal_pesanan' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|in:menunggu,diproses,selesai,dibatalkan',
        ]);

        Order::create($request->all());

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function edit(Order $order)
    {
        $customers = Customer::all();

        return view('orders.edit', compact('order', 'customers'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:customers,id',
            'nomor_pesanan' => 'required|string|unique:orders,nomor_pesanan,' . $order->id,
            'tanggal_pesanan' => 'required|date',
            'total_harga' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
            'status' => 'required|in:menunggu,diproses,selesai,dibatalkan',
        ]);

        $order->update($request->all());

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }
}