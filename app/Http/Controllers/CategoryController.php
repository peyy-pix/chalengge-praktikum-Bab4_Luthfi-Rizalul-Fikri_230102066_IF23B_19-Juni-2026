<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // GET /categories
    public function index(): View
    {
        $categories = Category::withCount('products')
            ->orderBy('name')
            ->paginate(10);

        return view('categories.index', compact('categories'));
    }

    // GET /categories/create
    public function create(): View
    {
        return view('categories.create');
    }

    // POST /categories
    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        $category = Category::create($request->validated());

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil ditambahkan!");
    }

    // GET /categories/{category}
    public function show(Category $category): View
    {
        $category->load('products');

        return view('categories.show', compact('category'));
    }

    // GET /categories/{category}/edit
    public function edit(Category $category): View
    {
        return view('categories.edit', compact('category'));
    }

    // PUT /categories/{category}
    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$category->name}\" berhasil diperbarui!");
    }

    // DELETE /categories/{category}
    public function destroy(Category $category): RedirectResponse
    {
        // Constraint: tidak boleh dihapus jika masih ada produk aktif
        $activeProducts = $category->products()->active()->count();

        if ($activeProducts > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" tidak dapat dihapus karena masih memiliki {$activeProducts} produk aktif.");
        }

        $nama = $category->name;
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}