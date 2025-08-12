<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    //====================================index page show==============================
    public function index()
    {
        $categories = Category::all();
        return view('backend.category.index', compact('categories'));
    }

    //==========================================create page show========================

    public function create()
    {
        return view('backend.category.create');
    }


    //===================================insert==========================================

    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            // 'slug' => 'required|string|max:255|unique:categories,slug'
        ]);

        $slug = Str::slug($request->slug);

        $count = Category::where('slug', 'LIKE', "{$slug}%")->count();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        Category::create([
            'name' => $request->category,
            'slug' => $slug,
            'status' => $request->status,

        ]);

        return redirect()->route('category_index')->with('message', 'Category created successfully!');
    }

    //=====================================active and inactive===================================
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();

        return redirect()->back()->with('message', 'Category status updated!');
    }


    //===========================================edit page show======================================
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('backend.category.edit', compact('category'));
    }

    //=============================================update ==============================================
    public function update(Request $request, $id)
    {
        $request->validate([
            'category' => 'required|string|max:255',
            'slug' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);


        $slug = Str::slug($request->slug);

        $count = Category::where('slug', 'LIKE', "{$slug}%")
            ->where('id', '!=', $id)
            ->count();

        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }

        // update
        $category->name = $request->category;
        $category->slug = $slug;
        $category->save();

        return redirect()->route('category_index')->with('message', 'Category updated successfully!');
    }


    //==========================================delete=====================================
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category_index')->with('message', 'Category deleted successfully!');
    }
}
