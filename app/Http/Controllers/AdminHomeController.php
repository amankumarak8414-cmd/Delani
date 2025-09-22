<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminHomeController extends Controller
{
    public function index()
    {
        return view('admin.frontend.dashboard.index');
    }

    public function brands()
    {
        return view('admin.frontend.brands.index');
    }


    public function shipping()
    {
        return view('admin.frontend.shipping.index');
    }

    public function discounts()
    {
        return view('admin.frontend.discount.index');
    }

    public function pages()
    {
        return view('admin.frontend.pages.index');
    }
}
