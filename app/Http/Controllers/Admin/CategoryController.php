<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(['name' => 'required', 'description' => 'required']);
        Category::create($request->all());
        return back()->with('success', 'Kategori berhasil ditambah!');
    }

    public function destroy($id)
    {
        Category::destroy($id);
        return back()->with('success', 'Kategori dihapus!');
    }
}