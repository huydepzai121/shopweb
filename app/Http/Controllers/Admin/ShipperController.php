<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreShipperRequest;
use App\Http\Requests\Admin\UpdateShipperRequest;
use App\Models\Shipper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipperController extends Controller
{
    public function index(Request $request): View
    {
        $query = Shipper::query();

        // Search by name, phone, email
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        // Sorting
        $sortField = $request->input('sort', 'created_at');
        $sortDirection = $request->input('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $shippers = $query->paginate(15)->withQueryString();

        return view('admin.shippers.index', compact('shippers'));
    }

    public function create(): View
    {
        return view('admin.shippers.create');
    }

    public function store(StoreShipperRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['tenant_id'] = current_tenant_id();
        $data['code'] = $this->generateCode();

        Shipper::create($data);

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được tạo thành công.');
    }

    public function show(Shipper $shipper): View
    {
        $shipper->load(['orders' => fn($q) => $q->latest()->limit(10)]);
        return view('admin.shippers.show', compact('shipper'));
    }

    public function edit(Shipper $shipper): View
    {
        return view('admin.shippers.edit', compact('shipper'));
    }

    public function update(UpdateShipperRequest $request, Shipper $shipper): RedirectResponse
    {
        $shipper->update($request->validated());

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được cập nhật thành công.');
    }

    public function destroy(Shipper $shipper): RedirectResponse
    {
        $shipper->delete();

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được xóa thành công.');
    }

    private function generateCode(): string
    {
        $lastShipper = Shipper::orderBy('id', 'desc')->first();
        $nextId = $lastShipper ? $lastShipper->id + 1 : 1;
        return 'SHP' . str_pad($nextId, 5, '0', STR_PAD_LEFT);
    }
}

