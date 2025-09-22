<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 1)
            ->latest()
            ->paginate(12); // per page kitne product chahiye
        return view('frontend.Home.index', compact('products'));
    }
    public function blog()
    {
        return view('frontend.blog.blog');
    }
    public function blogDetails()
    {
        return view('frontend.blog.blog-detail');
    }
    public function about()
    {
        return view('frontend.about.about');
    }
    public function products()
    {
        $products = Product::where('status', 1)->paginate(12); // 12 items per page
        return view('frontend.products.products', compact('products'));
    }


    public function projectDetails($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('frontend.products.product-detail', compact('product'));
    }


    public function shoppingCart()
    {
        return view('frontend.shop.shopping-cart');
    }

    public function contact()
    {
        return view('frontend.contact.contact');
    }
}
