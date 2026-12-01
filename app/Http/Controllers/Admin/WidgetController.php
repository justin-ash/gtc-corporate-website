<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Widget;
use Illuminate\Http\Request;

class WidgetController extends Controller
{
    public function index(Request $request)
    {
        $query = Widget::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('widget_code', 'like', "%{$search}%")
                  ->orWhere('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('page_filter')) {
            $query->where('page', $request->input('page_filter'));
        }

        $pages = Widget::select('page')->distinct()->pluck('page');

        $widgets = $query->orderBy('page', 'asc')->orderBy('id', 'asc')->paginate(15)->withQueryString();

        return view('admin.widgets.index', compact('widgets', 'pages'));
    }

    public function create()
    {
        $pages = Widget::select('page')->distinct()->pluck('page');
        return view('admin.widgets.create', compact('pages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'widget_code' => 'required|string|max:255|unique:widgets,widget_code',
            'title' => 'nullable|string|max:255',
            'description' => 'required|string',
            'page' => 'required|string|max:50',
            'is_active' => 'required|in:0,1',
        ]);

        Widget::create($validated);

        return redirect()->route('admin.widgets.index')->with('success', 'Widget created successfully!');
    }

    public function edit(Widget $widget)
    {
        $pages = Widget::select('page')->distinct()->pluck('page');
        return view('admin.widgets.edit', compact('widget', 'pages'));
    }

    public function update(Request $request, Widget $widget)
    {
        $validated = $request->validate([
            'widget_code' => 'required|string|max:255|unique:widgets,widget_code,' . $widget->id,
            'title' => 'nullable|string|max:255',
            'description' => 'required|string',
            'page' => 'required|string|max:50',
            'is_active' => 'required|in:0,1',
        ]);

        $widget->update($validated);

        return redirect()->route('admin.widgets.index')->with('success', 'Widget updated successfully!');
    }

    public function destroy(Widget $widget)
    {
        $widget->delete();
        return redirect()->route('admin.widgets.index')->with('success', 'Widget deleted successfully!');
    }
}
