<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoPage;
use Illuminate\Http\Request;

class SeoController extends Controller
{
    public function index(Request $request)
    {
        $query = SeoPage::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('page', 'like', "%{$search}%")
                  ->orWhere('meta_title', 'like', "%{$search}%");
        }

        $seoPages = $query->orderBy('id', 'asc')->paginate(12)->withQueryString();

        return view('admin.seo.index', compact('seoPages'));
    }

    public function create()
    {
        return view('admin.seo.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'page' => 'required|string|max:255|unique:seo_pages,page',
            'meta_title' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        SeoPage::create($validated);

        return redirect()->route('admin.seo.index')->with('success', 'SEO Page settings added successfully!');
    }

    public function edit(SeoPage $seo)
    {
        return view('admin.seo.edit', compact('seo'));
    }

    public function update(Request $request, SeoPage $seo)
    {
        $validated = $request->validate([
            'page' => 'required|string|max:255|unique:seo_pages,page,' . $seo->id,
            'meta_title' => 'required|string|max:255',
            'meta_keywords' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        $seo->update($validated);

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully!');
    }

    public function destroy(SeoPage $seo)
    {
        $seo->delete();
        return redirect()->route('admin.seo.index')->with('success', 'SEO page deleted successfully!');
    }
}
