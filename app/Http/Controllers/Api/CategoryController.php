<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = auth()->user()->categories()->latest()->get();

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'type'  => ['required', 'in:income,expense'],
            'color' => ['nullable', 'string', 'max:7'],
            'icon'  => ['nullable', 'string', 'max:50'],
        ]);

        $category = auth()->user()->categories()->create($validated);

        return response()->json($category, 201);
    }

    public function show(Category $category): JsonResponse
    {
        $this->authorize('view', $category);

        return response()->json($category);
    }

    public function update(Request $request, Category $category): JsonResponse
    {
        $this->authorize('update', $category);

        $validated = $request->validate([
            'name'  => ['sometimes', 'string', 'max:255'],
            'type'  => ['sometimes', 'in:income,expense'],
            'color' => ['nullable', 'string', 'max:7'],
            'icon'  => ['nullable', 'string', 'max:50'],
        ]);

        $category->update($validated);

        return response()->json($category);
    }

    public function destroy(Category $category): JsonResponse
    {
        $this->authorize('delete', $category);

        $category->delete();

        return response()->json(['message' => 'Categoría eliminada correctamente']);
    }
}