<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FurnitureCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FurnitureCategoryController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $mainCategories = FurnitureCategory::withCount('subcategories')
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->appends(['search' => $search]);

        return view('admin.furniture-categories.index', compact('mainCategories', 'search'));
    }

    public function create()
    {
        return view('admin.furniture-categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:furniture_categories,name',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('furniture-categories', $imageName, 'public');
            $data['image'] = $imageName;
        }

        FurnitureCategory::create($data);

        return redirect()->route('admin.furniture-categories.index')
            ->with('success', 'Main category created successfully');
    }

    public function edit(FurnitureCategory $furnitureCategory)
    {
        return view('admin.furniture-categories.edit', compact('furnitureCategory'));
    }

    public function update(Request $request, FurnitureCategory $furnitureCategory)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:furniture_categories,name,' . $furnitureCategory->id,
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'nullable|boolean',
        ]);

        $data['status'] = $request->boolean('status', true);

        if ($request->hasFile('image')) {
            if ($furnitureCategory->image) {
                Storage::disk('public')->delete('furniture-categories/' . $furnitureCategory->image);
            }

            $image = $request->file('image');
            $imageName = time() . '-' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('furniture-categories', $imageName, 'public');
            $data['image'] = $imageName;
        }

        $furnitureCategory->update($data);

        return redirect()->route('admin.furniture-categories.index')
            ->with('success', 'Main category updated successfully');
    }

    public function destroy(FurnitureCategory $furnitureCategory)
    {
        if ($furnitureCategory->image) {
            Storage::disk('public')->delete('furniture-categories/' . $furnitureCategory->image);
        }

        $furnitureCategory->delete();

        return redirect()->route('admin.furniture-categories.index')
            ->with('success', 'Main category deleted successfully');
    }
}
