<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {

        $banners = Banner::latest()->get();
        return view('admin.banners.index', compact('banners'));
    }
    public function create()
    {
        // Logic to show the form for creating a new banner
        return view('admin.banners.add-banner');
    }
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'link' => 'nullable|url',
            'position' => 'required|in:home,category,sidebar',
            'is_active' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // ✅ Handle Image Upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'banner_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('banners/Img'), $imageName);
        }

        // ✅ Create Banner
        Banner::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image' => $imageName ?? '',
            'link' => $request->link,
            'position' => $request->position,
            'is_active' => $request->is_active,
        ]);

        return redirect()->route('admin.banners.index')
            ->with('success', 'Banner created successfully.');
    }
    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin.banners.edit', compact('banner'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'link' => 'nullable|url',
            'position' => 'required|in:home,category,sidebar',
            'is_active' => 'required|boolean',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $banner = Banner::findOrFail($id);

        // Handle image upload if a new one is provided
        if ($request->hasFile('image')) {
            // Delete old image
            $oldImagePath = public_path('banners/img/' . $banner->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            // Upload new image
            $image = $request->file('image');
            $imageName = 'banner_' . time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('banners/img'), $imageName);

            // Update image name in DB
            $banner->image = $imageName;
        }

        // Update other fields
        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->link = $request->link;
        $banner->position = $request->position;
        $banner->is_active = $request->is_active;

        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);

        // Correct path: /banners/img/filename.jpg
        $imagePath = public_path('banners/img/' . $banner->image);

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }

        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully!');
    }
}
