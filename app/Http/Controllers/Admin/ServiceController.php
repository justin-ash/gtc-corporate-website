<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        $services = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'key_areas' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'is_active' => 'required|in:0,1',
            'thumbnail' => 'nullable|image|max:5120',
        ]);

        $service = new Service();
        $service->title = $validated['title'];
        $service->short_description = $validated['short_description'] ?? null;
        $service->description = $validated['description'] ?? null;
        $service->key_areas = $validated['key_areas'] ?? null;
        $service->link = $validated['link'] ?? null;
        $service->icon = $validated['icon'] ?? 'flaticon-business';
        $service->is_active = (int) $validated['is_active'];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/services'), $filename);
            $service->thumbnail_path = 'uploads/services/' . $filename;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully!');
    }

    public function edit(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'short_description' => 'nullable|string',
            'description' => 'nullable|string',
            'key_areas' => 'nullable|string',
            'link' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'is_active' => 'required|in:0,1',
            'thumbnail' => 'nullable|image|max:5120',
        ]);

        $service->title = $validated['title'];
        $service->short_description = $validated['short_description'] ?? null;
        $service->description = $validated['description'] ?? null;
        $service->key_areas = $validated['key_areas'] ?? null;
        $service->link = $validated['link'] ?? null;
        $service->icon = $validated['icon'] ?? $service->icon;
        $service->is_active = (int) $validated['is_active'];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/services'), $filename);
            $service->thumbnail_path = 'uploads/services/' . $filename;
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully!');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully!');
    }
}
