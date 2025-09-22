<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index()
    {
        $billings = Billing::latest()->paginate(10);
        return view('admin.billings.index', compact('billings'));
    }

    public function show($id)
    {
        $billing = Billing::findOrFail($id);
        return view('admin.billings.show', compact('billing'));
    }

    public function destroy($id)
    {
        Billing::findOrFail($id)->delete();
        return redirect()->route('admin.billings.index')->with('success', 'Billing deleted successfully.');
    }
}
