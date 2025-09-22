<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{

    public function products()
    {
        $products = Product::latest()->get();
        return view('admin.frontend.products.index', compact('products'));
    }
    public function createProduct()
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();
        $brands = Brand::all();

        return view('admin.frontend.products.create', compact('categories', 'subcategories', 'brands'));
    }
    public function store(Request $request)
    {
        // 1. Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:products,slug',
            'sku' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:1000',
            'full_description' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mrp' => 'required|numeric',
            'selling_price' => 'required|numeric|lte:mrp',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'color' => 'nullable|string',
            'size' => 'nullable|string',
            'variant' => 'nullable|string',
            'tags' => 'nullable|string',
            'return_policy' => 'nullable|string',
            'cod_available' => 'nullable|boolean',
            'warranty_info' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        // 2. Generate Slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        }

        // 3. Handle Main Image Upload
        if ($request->hasFile('main_image')) {
            $mainImagePath = $request->file('main_image')->store('uploads/products', 'public');
            $validated['main_image'] = $mainImagePath;
        }

        // 4. Handle Gallery Images Upload
        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('uploads/products/gallery', 'public');
                $galleryPaths[] = $path;
            }
            $validated['gallery_images'] = json_encode($galleryPaths);
        }

        // 5. Save to DB
        Product::create($validated);

        // 6. Redirect with success message
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $subcategories = Subcategory::all();
        $brands = Brand::all();

        return view('admin.frontend.products.edit', compact('product', 'categories', 'subcategories', 'brands'));
    }
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // 1. Validation
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:products,slug,' . $product->id,
            'sku' => 'nullable|string|max:100',
            'short_description' => 'nullable|string|max:1000',
            'full_description' => 'nullable|string',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'mrp' => 'required|numeric',
            'selling_price' => 'required|numeric|lte:mrp',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'brand_id' => 'nullable|exists:brands,id',
            'color' => 'nullable|string',
            'size' => 'nullable|string',
            'variant' => 'nullable|string',
            'tags' => 'nullable|string',
            'return_policy' => 'nullable|string',
            'warranty_info' => 'nullable|string',
            'cod_available' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'is_trending' => 'nullable|boolean',
            'is_new' => 'nullable|boolean',
            'status' => 'nullable|boolean',
        ]);

        // 2. Generate Slug if empty
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        }

        // 3. Handle Main Image (replace old)
        if ($request->hasFile('main_image')) {
            if ($product->main_image && Storage::disk('public')->exists($product->main_image)) {
                Storage::disk('public')->delete($product->main_image);
            }
            $mainImagePath = $request->file('main_image')->store('uploads/products', 'public');
            $validated['main_image'] = $mainImagePath;
        }

        // 4. Handle Gallery Images
        if ($request->hasFile('gallery_images')) {
            // Optional: delete old gallery images
            if ($product->gallery_images) {
                $oldGallery = json_decode($product->gallery_images, true);
                foreach ($oldGallery as $img) {
                    if (Storage::disk('public')->exists($img)) {
                        Storage::disk('public')->delete($img);
                    }
                }
            }

            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $path = $image->store('uploads/products/gallery', 'public');
                $galleryPaths[] = $path;
            }
            $validated['gallery_images'] = json_encode($galleryPaths);
        }

        // 5. Update in DB
        $product->update($validated);

        // 6. Redirect back with message
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        // Delete main image
        if ($product->main_image && \Storage::disk('public')->exists($product->main_image)) {
            \Storage::disk('public')->delete($product->main_image);
        }

        // Delete gallery images
        if ($product->gallery_images) {
            $gallery = json_decode($product->gallery_images, true);
            foreach ($gallery as $imagePath) {
                if (\Storage::disk('public')->exists($imagePath)) {
                    \Storage::disk('public')->delete($imagePath);
                }
            }
        }

        // Delete product from DB
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
