<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('project_name', 'like', "%{$search}%")
                  ->orWhere('project_type', 'like', "%{$search}%")
                  ->orWhere('project_location', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status') === 'active' ? 1 : 0);
        }

        $projects = $query->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'short_description' => 'nullable|string|max:500',
            'is_active' => 'required|in:0,1',
            'project_location' => 'nullable|string|max:255',
            'project_type' => 'nullable|string|max:255',
            'established_date' => 'nullable|date',
            'website' => 'nullable|string|max:255',
            'detail_text' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery.*' => 'nullable|image|max:10240',
        ]);

        $project = new Project();
        $project->project_name = $validated['project_name'];
        $project->slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['project_name']);
        $project->short_description = $validated['short_description'] ?? null;
        $project->is_active = (int) $validated['is_active'];
        $project->project_location = $validated['project_location'] ?? null;
        $project->project_type = $validated['project_type'] ?? null;
        $project->established_date = $validated['established_date'] ?? null;
        $project->website = $validated['website'] ?? null;
        $project->detail_text = $validated['detail_text'] ?? null;

        // Handle Thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/projects/thumbnails'), $filename);
            $project->thumbnail = 'uploads/projects/thumbnails/' . $filename;
        }

        // Handle Gallery multiple uploads
        $galleryImages = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/projects'), $filename);
                $galleryImages[] = 'uploads/projects/' . $filename;
            }
        }
        $project->gallery = $galleryImages;

        $project->save();

        return redirect()->route('admin.projects.index')->with('success', 'Portfolio created successfully!');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $project->id,
            'short_description' => 'nullable|string|max:500',
            'is_active' => 'required|in:0,1',
            'project_location' => 'nullable|string|max:255',
            'project_type' => 'nullable|string|max:255',
            'established_date' => 'nullable|date',
            'website' => 'nullable|string|max:255',
            'detail_text' => 'nullable|string',
            'thumbnail' => 'nullable|image|max:5120',
            'gallery.*' => 'nullable|image|max:10240',
        ]);

        $project->project_name = $validated['project_name'];
        if (!empty($validated['slug'])) {
            $project->slug = Str::slug($validated['slug']);
        } elseif (empty($project->slug)) {
            $project->slug = Str::slug($validated['project_name']);
        }
        $project->short_description = $validated['short_description'] ?? null;
        $project->is_active = (int) $validated['is_active'];
        $project->project_location = $validated['project_location'] ?? null;
        $project->project_type = $validated['project_type'] ?? null;
        $project->established_date = $validated['established_date'] ?? null;
        $project->website = $validated['website'] ?? null;
        $project->detail_text = $validated['detail_text'] ?? null;

        // Handle Thumbnail
        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/projects/thumbnails'), $filename);
            $project->thumbnail = 'uploads/projects/thumbnails/' . $filename;
        }

        // Handle Gallery
        $currentGallery = is_array($project->gallery) ? $project->gallery : (json_decode($project->gallery, true) ?? []);
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                $filename = uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/projects'), $filename);
                $currentGallery[] = 'uploads/projects/' . $filename;
            }
        }
        $project->gallery = $currentGallery;

        $project->save();

        return redirect()->route('admin.projects.index')->with('success', 'Portfolio updated successfully!');
    }

    public function destroy(Project $project)
    {
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Portfolio deleted successfully!');
    }

    public function deleteGalleryImage(Request $request, Project $project)
    {
        $imageToDelete = $request->input('image');
        $currentGallery = is_array($project->gallery) ? $project->gallery : (json_decode($project->gallery, true) ?? []);

        $newGallery = array_values(array_filter($currentGallery, function($img) use ($imageToDelete) {
            return $img !== $imageToDelete;
        }));

        $project->gallery = $newGallery;
        $project->save();

        return response()->json(['success' => true]);
    }
}
