<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shipping;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $shippings = Shipping::all();
        return view('admin.shipping.index', compact('shippings'));
    }

    public function create()
    {
        // Logic to show form for creating new shipping method
        return view('admin.shipping.add-shipping');
    }
    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);


        Shipping::create([
            'type' => $request->type,
            'cost' => $request->cost,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping created successfully!');
    }
    public function edit($id)
    {
        $shipping = Shipping::findOrFail($id);
        return view('admin.shipping.edit', compact('shipping'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'type' => 'required|string|max:255',
            'cost' => 'required|numeric|min:1',
            'description' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $shipping = Shipping::findOrFail($id);
        $shipping->update([
            'type' => $request->type,
            'cost' => $request->cost,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping updated successfully!');
    }
    public function destroy($id)
    {
        $shipping = Shipping::findOrFail($id);
        $shipping->delete();

        return redirect()->route('admin.shipping.index')->with('success', 'Shipping deleted successfully!');
    }
}
