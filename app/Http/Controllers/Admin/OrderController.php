<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrderRequest;
use App\Http\Requests\Admin\UpdateOrderRequest;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Shipper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::with(['customer', 'shipper']);

        // Search by order number, customer name
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$search}%"));
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Filter by shipper
        if ($shipperId = $request->input('shipper_id')) {
            $query->where('shipper_id', $shipperId);
        }

        // Filter by date range
        if ($from = $request->input('from_date')) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to = $request->input('to_date')) {
            $query->whereDate('created_at', '<=', $to);
        }

        // Sorting
        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $orders = $query->paginate(15)->withQueryString();
        $shippers = Shipper::active()->get();

        return view('admin.orders.index', compact('orders', 'shippers'));
    }

    public function create(): View
    {
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();
        $shippers = Shipper::where('status', 'active')->get();

        return view('admin.orders.create', compact('customers', 'products', 'shippers'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, &$order) {
            $subtotal = 0;
            foreach ($data['items'] as $item) {
                $subtotal += $item['quantity'] * $item['price'];
            }

            $order = Order::create([
                'tenant_id' => current_tenant_id(),
                'order_number' => $this->generateOrderNumber(),
                'customer_id' => $data['customer_id'],
                'shipper_id' => $data['shipper_id'] ?? null,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $data['shipping_fee'] ?? 0,
                'discount' => $data['discount'] ?? 0,
                'total' => $subtotal + ($data['shipping_fee'] ?? 0) - ($data['discount'] ?? 0),
                'shipping_address' => $data['shipping_address'],
                'shipping_district' => $data['shipping_district'] ?? null,
                'shipping_city' => $data['shipping_city'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                $product = Product::find($item['product_id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);
            }
        });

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
        $order->load('items');
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();
        $shippers = Shipper::where('status', 'active')->get();

        return view('admin.orders.edit', compact('order', 'customers', 'products', 'shippers'));
    }

    public function update(UpdateOrderRequest $request, Order $order): RedirectResponse
    {
        $data = $request->validated();

        // Update status timestamps
        if ($data['status'] !== $order->status) {
            if ($data['status'] === 'confirmed') {
                $data['confirmed_at'] = now();
            } elseif ($data['status'] === 'shipping') {
                $data['shipped_at'] = now();
            } elseif ($data['status'] === 'delivered') {
                $data['delivered_at'] = now();
            }
        }

        DB::transaction(function () use ($data, $order, $request) {
            // Update order basic info
            $order->update([
                'customer_id' => $data['customer_id'],
                'shipper_id' => $data['shipper_id'] ?? null,
                'status' => $data['status'],
                'shipping_address' => $data['shipping_address'],
                'shipping_district' => $data['shipping_district'] ?? null,
                'shipping_city' => $data['shipping_city'] ?? null,
                'notes' => $data['notes'] ?? null,
                'shipping_fee' => $data['shipping_fee'] ?? 0,
                'discount' => $data['discount'] ?? 0,
                'confirmed_at' => $data['confirmed_at'] ?? $order->confirmed_at,
                'shipped_at' => $data['shipped_at'] ?? $order->shipped_at,
                'delivered_at' => $data['delivered_at'] ?? $order->delivered_at,
            ]);

            // Update items if provided
            if ($request->has('items')) {
                $order->items()->delete();
                $subtotal = 0;

                foreach ($request->input('items') as $item) {
                    if (empty($item['product_id'])) continue;

                    $product = Product::find($item['product_id']);
                    $itemTotal = $item['quantity'] * $item['price'];
                    $subtotal += $itemTotal;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product_id'],
                        'product_name' => $product->name,
                        'product_sku' => $product->sku,
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'total' => $itemTotal,
                    ]);
                }

                $order->update([
                    'subtotal' => $subtotal,
                    'total' => $subtotal + ($data['shipping_fee'] ?? 0) - ($data['discount'] ?? 0),
                ]);
            }
        });

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được cập nhật thành công.');
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Đơn hàng đã được xóa thành công.');
    }

    private function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $lastOrder = Order::where('order_number', 'like', "DH{$date}%")
            ->orderBy('order_number', 'desc')
            ->first();

        if ($lastOrder) {
            $lastNumber = (int) substr($lastOrder->order_number, -4);
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return 'DH' . $date . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }
}

