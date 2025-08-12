<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Project;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    //====================================index page show==============================
    public function index()
    {
        $projects = Project::all();
        return view('backend.project.index', compact('projects'));
    }

    //==========================================create page show========================

    public function create()
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();
        return view('backend.project.create', compact('categories', 'subcategories'));
    }

    //==========================================store============================

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        // $slug = $request->slug ?? Str::slug($request->title);
        $slug = Str::slug($request->slug);

        $count = Project::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }


        $featured_image = null;
        if ($request->hasFile('featured_image')) {
            $file = $request->file('featured_image');
            $extension = $file->getClientOriginalExtension();
            $featured_image = 'thumbel_' . time() . '_' . uniqid() . '.' . $extension;
            $file->move(public_path('images/projects'), $featured_image);
            $featured_image = $featured_image;
        }

        $galleryPaths = [];
        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $galleryName = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                $image->move(public_path('images/projects'), $galleryName);
                $galleryPaths[] = $galleryName;
            }
        }


        // Save using create()
        Project::create([
            'title' => $request->title,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'location' => $request->location,
            'area_sqft' => $request->area_sqft,
            'project_type' => $request->project_type,
            'completion_year' => $request->completion_year,
            'client_name' => $request->client_name,
            'architect_name' => $request->architect_name,
            'video_url' => $request->video_url,
            'featured_image' => $featured_image,
            'gallery_images' => json_encode($galleryPaths),
        ]);

        return redirect()->route('project_index')->with('message', 'Project created successfully!');
    }


    //==========================================edit================================

    public function edit($id)
    {
        $categories = Category::all();
        $subcategories = Subcategory::all();
        $project = Project::findOrFail($id);
        return view('backend.project.edit', compact('project', 'categories', 'subcategories'));
    }
    //==========================================update==========================================

    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'subcategory_id' => 'nullable|exists:subcategories,id',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png',
            'gallery_images.*' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        // $slug = $request->slug ?? Str::slug($request->title);
        $slug = Str::slug($request->slug);

        $count = Project::where('slug', 'LIKE', "{$slug}%")
            ->where('id', '!=', $id)
            ->count();

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        // 1. Handle featured image
        $featured_image = $project->featured_image;
        if ($request->hasFile('featured_image')) {
            if ($featured_image && file_exists(public_path('images/projects/' . $featured_image))) {
                unlink(public_path('images/projects/' . $featured_image));
            }

            $file = $request->file('featured_image');
            $extension = $file->getClientOriginalExtension();
            $featured_image = 'thumbel_' . time() . '_' . uniqid() . '.' . $extension;
            $file->move(public_path('images/projects'), $featured_image);
        }

        // 2. Handle gallery images
        $galleryPaths = json_decode($project->gallery_images, true) ?? [];
        if ($request->hasFile('gallery_images')) {

            foreach ($galleryPaths as $oldImg) {
                $path = public_path('images/projects/' . $oldImg);
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $galleryPaths = [];
            foreach ($request->file('gallery_images') as $image) {
                $extension = $image->getClientOriginalExtension();
                $galleryName = 'gallery_' . time() . '_' . uniqid() . '.' . $extension;
                $image->move(public_path('images/projects'), $galleryName);
                $galleryPaths[] = $galleryName;
            }
        }

        // 3. Update record
        $project->update([
            'title' => $request->title,
            'slug' => $slug,
            'category_id' => $request->category_id,
            'subcategory_id' => $request->subcategory_id,
            'short_description' => $request->short_description,
            'description' => $request->description,
            'location' => $request->location,
            'area_sqft' => $request->area_sqft,
            'project_type' => $request->project_type,
            'completion_year' => $request->completion_year,
            'client_name' => $request->client_name,
            'architect_name' => $request->architect_name,
            'video_url' => $request->video_url,
            'featured_image' => $featured_image,
            'gallery_images' => json_encode($galleryPaths),
        ]);

        return redirect()->route('project_index')->with('message', 'Project updated successfully!');
    }
    //=====================================active and inactive===================================
    public function toggleStatus($id)
    {
        $project = Project::findOrFail($id);
        $project->status = $project->status == 1 ? 0 : 1;
        $project->save();

        return redirect()->back()->with('message', 'Project status updated!');
    }

    //==========================================delete================================
    public function destroy($id)
    {
        $project = Project::findOrFail($id);

        // Delete featured image
        if ($project->featured_image) {
            $featuredPath = public_path('images/projects/' . $project->featured_image);
            if (file_exists($featuredPath)) {
                unlink($featuredPath);
            }
        }

        // Delete gallery images (stored as JSON array)
        if ($project->gallery_images) {
            $galleryImages = json_decode($project->gallery_images, true);

            if (is_array($galleryImages)) {
                foreach ($galleryImages as $image) {
                    $galleryPath = public_path('images/projects/' . $image);
                    if (file_exists($galleryPath)) {
                        unlink($galleryPath);
                    }
                }
            }
        }

        // Finally, delete the project record from database
        $project->delete();

        return redirect()->back()->with('message', 'Project deleted successfully.');
    }
}
