<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(Request $request)
    {
        $banners = Banner::orderBy('id', 'desc')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|in:0,1',
            'image' => 'nullable|image|max:10240',
        ]);

        $banner = new Banner();
        $banner->title = $validated['title'];
        $banner->main_title = $validated['main_title'];
        $banner->button_text = $validated['button_text'] ?? 'Explore Our Solutions >';
        $banner->button_link = $validated['button_link'] ?? '/our-expertise';
        $banner->description = $validated['description'] ?? null;
        $banner->is_active = (int) $validated['is_active'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banner'), $filename);
            $banner->image = 'uploads/banner/' . $filename;
        }

        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner created successfully!');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'main_title' => 'required|string|max:255',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'required|in:0,1',
            'image' => 'nullable|image|max:10240',
        ]);

        $banner->title = $validated['title'];
        $banner->main_title = $validated['main_title'];
        $banner->button_text = $validated['button_text'] ?? $banner->button_text;
        $banner->button_link = $validated['button_link'] ?? $banner->button_link;
        $banner->description = $validated['description'] ?? null;
        $banner->is_active = (int) $validated['is_active'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/banner'), $filename);
            $banner->image = 'uploads/banner/' . $filename;
        }

        $banner->save();

        return redirect()->route('admin.banners.index')->with('success', 'Banner updated successfully!');
    }

    public function destroy(Banner $banner)
    {
        $banner->delete();
        return redirect()->route('admin.banners.index')->with('success', 'Banner deleted successfully!');
    }
}
