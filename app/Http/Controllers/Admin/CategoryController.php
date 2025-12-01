<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.category', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|string|unique:categories,name',
        ]);

        Category::create([
            'name'=>$request->name,
        ]);

        return redirect()->back()->with('success','Kategori berhasil ditambahkan');
    }

    public function edit(Category $category)
    {
        return view('admin.category_edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name'=>'required|string|unique:categories,name,'.$category->id,
        ]);

        $category->update(['name'=>$request->name]);

        return redirect()->back()->with('success','Kategori berhasil diperbarui');
    }

    public function destroy(Category $category)
    {
        $category->delete();
        return redirect()->back()->with('success','Kategori berhasil dihapus');
    }
}

