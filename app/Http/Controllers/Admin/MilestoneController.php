<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    public function index(Request $request)
    {
        $milestones = Milestone::orderBy('year', 'desc')->paginate(10);
        return view('admin.milestones.index', compact('milestones'));
    }

    public function create()
    {
        return view('admin.milestones.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:2099',
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $milestone = new Milestone();
        $milestone->title = $validated['title'];
        $milestone->year = $validated['year'];
        $milestone->description = $validated['description'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/milestones'), $filename);
            $milestone->image = 'uploads/milestones/' . $filename;
        }

        $milestone->save();

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone added successfully!');
    }

    public function edit(Milestone $milestone)
    {
        return view('admin.milestones.edit', compact('milestone'));
    }

    public function update(Request $request, Milestone $milestone)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:2099',
            'description' => 'required|string',
            'image' => 'nullable|image|max:5120',
        ]);

        $milestone->title = $validated['title'];
        $milestone->year = $validated['year'];
        $milestone->description = $validated['description'];

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/milestones'), $filename);
            $milestone->image = 'uploads/milestones/' . $filename;
        }

        $milestone->save();

        return redirect()->route('admin.milestones.index')->with('success', 'Milestone updated successfully!');
    }

    public function destroy(Milestone $milestone)
    {
        $milestone->delete();
        return redirect()->route('admin.milestones.index')->with('success', 'Milestone deleted successfully!');
    }
}
