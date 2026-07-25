<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\FurnitureCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $categories = Category::with('mainCategories')
            ->when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('slug', 'like', "%{$search}%");
        })
            ->latest()
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        $mainCategories = FurnitureCategory::where('status', 1)->orderBy('name')->get();

        return view('admin.categories.create', compact('mainCategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'main_category_ids' => 'nullable|array',
            'main_category_ids.*' => 'exists:furniture_categories,id',
        ]);

        $data = $request->only('name', 'status');
        $data['slug'] = Str::slug($request->name);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('categories', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $category = Category::create($data);
        $category->mainCategories()->sync($request->input('main_category_ids', []));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Subcategory created successfully');
    }


    public function edit(Category $category)
    {
        $mainCategories = FurnitureCategory::where('status', 1)->orderBy('name')->get();
        $category->load('mainCategories');

        return view('admin.categories.edit', compact('category', 'mainCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'main_category_ids' => 'nullable|array',
            'main_category_ids.*' => 'exists:furniture_categories,id',
        ]);

        $data = [
            'name'   => $request->name,
            'slug'   => Str::slug($request->name),
            'status' => $request->status ?? 1,
        ];

        if ($request->hasFile('image')) {

            // 🔴 delete old image
            if ($category->image) {
                Storage::disk('public')->delete('categories/' . $category->image);
            }

            // ✅ upload new image
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('categories', $imageName, 'public');

            $data['image'] = $imageName;
        }

        $category->update($data);
        $category->mainCategories()->sync($request->input('main_category_ids', []));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Subcategory updated successfully');
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Subcategory deleted successfully');
    }
}
