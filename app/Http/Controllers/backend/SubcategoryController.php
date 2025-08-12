<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SubcategoryController extends Controller
{
    public function index()
    {
        $subcategories = SubCategory::with('category')->get();
        return view('backend.subcategory.index', compact('subcategories'));
    }
    //=========================================create page show===================================
    public function create()
    {
        $categories = Category::all();
        return view('backend.subcategory.create', compact('categories'));
    }
    //=========================================inseret==========================================
    public function store(Request $request)
    {
        $request->validate([
            'cat_id'      => 'required|exists:categories,id',
            'subcategory' => 'required|string|max:255',
        ]);

        // Slug generate
        $slug = Str::slug($request->slug);

        // if slug are same 
        $count = Subcategory::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Subcategory::create([
            'cat_id' => $request->cat_id,
            'name'   => $request->subcategory,
            'slug'   => $slug,
            'status' => $request->status,
        ]);

        return redirect()->route('subcategory_index')->with('message', 'Subcategory created successfully!');
    }

    //=========================================edit page show===================================
    public function edit($id)
    {
        $categories = Category::all();
        $subcategory = SubCategory::findOrFail($id);
        return view('backend.subcategory.edit', compact('subcategory', 'categories'));
    }


    //================================================update====================================

    public function update(Request $request, $id)
    {
        $request->validate([
            'subcategory' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        $subcategory = SubCategory::findOrFail($id);

        if ($request->filled('cat_id')) {
            $subcategory->cat_id = $request->cat_id;
        }

        $subcategory->name = $request->subcategory;

        $slug = Str::slug($request->slug);

        $count = SubCategory::where('slug', 'LIKE', "{$slug}%")
            ->where('id', '!=', $id)
            ->count();

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        $subcategory->slug = $slug;

        $subcategory->save();

        return redirect()->route('subcategory_index')->with('message', 'Subcategory updated successfully!');
    }
    //====================================active and inactive======================================
    public function toggleStatus($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->status = $subcategory->status == 1 ? 0 : 1;
        $subcategory->save();

        return redirect()->back()->with('message', 'Subcategory status updated!');
    }


    //====================================================delete=====================================
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return redirect()->route('subcategory_index')->with('message', 'Subcategory deleted successfully!');
    }
}
