<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('name')
            ->paginate(10);
        return view(
            'categories.index',
            compact('categories')
        );
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        Category::create(
            $request->validated()
        );

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil ditambahkan.'
            );
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $category->update(
            $request->validated()
        );

        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil diperbarui.'
            );
    }

    public function destroy(Category $category)
    {
        if ($category->tickets()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with(
                    'error',
                    'Kategori sudah digunakan dan tidak dapat dihapus.'
                );
        }
        $category->delete();
        return redirect()
            ->route('categories.index')
            ->with(
                'success',
                'Kategori berhasil dihapus.'
            );
    }
}
