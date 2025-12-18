<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::with(['customer', 'shipper'])->latest()->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();
        $shippers = Shipper::where('status', 'active')->get();

        return view('admin.orders.create', compact('customers', 'products', 'shippers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipper_id' => 'nullable|exists:shippers,id',
            'status' => 'required|in:pending,processing,delivering,completed,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'shipping_address' => 'required|string|max:500',
            'notes' => 'nullable|string',
        ]);

        Order::create($validated);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được tạo thành công.');
    }

    public function show(Order $order): View
    {
        $order->load(['customer', 'shipper', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order): View
    {
        $customers = Customer::all();
        $shippers = Shipper::where('status', 'active')->get();

        return view('admin.orders.edit', compact('order', 'customers', 'shippers'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'shipper_id' => 'nullable|exists:shippers,id',
            'status' => 'required|in:pending,processing,delivering,completed,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'shipping_address' => 'required|string|max:500',
            'notes' => 'nullable|string',
        ]);

        $order->update($validated);

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được cập nhật thành công.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được xóa thành công.');
    }
}

