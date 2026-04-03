<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $categories = Category::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            })
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate((int) $request->input('per_page', 15));

        return response()->json($categories);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateCategory($request);
        $category = Category::create($validated);

        return response()->json([
            'message' => 'Category created successfully.',
            'data' => $category,
        ], 201);
    }

    public function show(Category $category): JsonResponse
    {
        return response()->json([
            'data' => $category,
        ]);
    }

    public function update(Request $request, Category $category): JsonResponse
    {
        $validated = $this->validateCategory($request, $category->id);
        $category->update($validated);

        return response()->json([
            'message' => 'Category updated successfully.',
            'data' => $category,
        ]);
    }

    public function destroy(Category $category): JsonResponse
    {
        $category->delete();

        return response()->json([
            'message' => 'Category deleted successfully.',
        ]);
    }

    private function validateCategory(Request $request, ?int $categoryId = null): array
    {
        $isUpdate = $categoryId !== null;
        $requiredRule = $isUpdate ? 'sometimes' : 'required';
        $nullableRule = $isUpdate ? 'sometimes' : 'nullable';

        return $request->validate([
            'name' => [$requiredRule, 'required', 'string', 'max:255'],
            'slug' => [
                $requiredRule,
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug')->ignore($categoryId),
            ],
            'parent_id' => [$nullableRule, 'nullable', 'integer', 'exists:categories,id'],
            'is_active' => [$nullableRule, 'nullable', 'boolean'],
            'sort_order' => [$nullableRule, 'nullable', 'integer', 'min:0'],
        ]);
    }
}
