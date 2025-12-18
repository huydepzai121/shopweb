<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipper;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShipperController extends Controller
{
    public function index(): View
    {
        $shippers = Shipper::paginate(15);
        return view('admin.shippers.index', compact('shippers'));
    }

    public function create(): View
    {
        return view('admin.shippers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:shippers',
            'phone' => 'required|string|max:20',
            'status' => 'required|in:active,inactive,on-leave,blocked',
        ]);

        Shipper::create($validated);

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được tạo thành công.');
    }

    public function show(Shipper $shipper): View
    {
        return view('admin.shippers.show', compact('shipper'));
    }

    public function edit(Shipper $shipper): View
    {
        return view('admin.shippers.edit', compact('shipper'));
    }

    public function update(Request $request, Shipper $shipper): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:shippers,email,' . $shipper->id,
            'phone' => 'required|string|max:20',
            'status' => 'required|in:active,inactive,on-leave,blocked',
        ]);

        $shipper->update($validated);

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được cập nhật thành công.');
    }

    public function destroy(Shipper $shipper): RedirectResponse
    {
        $shipper->delete();

        return redirect()->route('admin.shippers.index')
            ->with('success', 'Shipper đã được xóa thành công.');
    }
}

