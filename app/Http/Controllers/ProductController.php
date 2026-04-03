<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $products = Product::with(['category', 'details'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->string('search')->toString();
                $query->where(function ($searchQuery) use ($search) {
                    $searchQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('is_active'), function ($query) use ($request) {
                $query->where('is_active', filter_var($request->input('is_active'), FILTER_VALIDATE_BOOL));
            })
            ->latest()
            ->paginate((int) $request->input('per_page', 15));

        return response()->json($products);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validateProduct($request);

        $product = DB::transaction(function () use ($validated) {
            $details = $validated['details'] ?? null;
            unset($validated['details']);

            $product = Product::create($validated);

            if ($details !== null) {
                $product->details()->create($details);
            }

            return $product->load(['category', 'details']);
        });

        return response()->json([
            'message' => 'Product created successfully.',
            'data' => $product,
        ], 201);
    }

    public function show(Product $product): JsonResponse
    {
        return response()->json([
            'data' => $product->load(['category', 'details']),
        ]);
    }

    public function update(Request $request, Product $product): JsonResponse
    {
        $validated = $this->validateProduct($request, $product->id);

        $product = DB::transaction(function () use ($validated, $product) {
            $details = $validated['details'] ?? null;
            unset($validated['details']);

            $product->update($validated);

            if ($details !== null) {
                $product->details()->updateOrCreate(
                    ['product_id' => $product->id],
                    $details
                );
            }

            return $product->load(['category', 'details']);
        });

        return response()->json([
            'message' => 'Product updated successfully.',
            'data' => $product,
        ]);
    }

    public function destroy(Product $product): JsonResponse
    {
        $product->delete();

        return response()->json([
            'message' => 'Product deleted successfully.',
        ]);
    }

    private function validateProduct(Request $request, ?int $productId = null): array
    {
        $isUpdate = $productId !== null;
        $requiredRule = $isUpdate ? 'sometimes' : 'required';
        $nullableRule = $isUpdate ? 'sometimes' : 'nullable';

        $rules = [
            'category_id' => [$nullableRule, 'nullable', 'integer', 'exists:categories,id'],
            'sku' => [
                $requiredRule,
                'required',
                'string',
                'max:100',
                Rule::unique('products', 'sku')->ignore($productId),
            ],
            'name' => [$requiredRule, 'required', 'string', 'max:255'],
            'slug' => [
                $requiredRule,
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug')->ignore($productId),
            ],
            'short_description' => [$nullableRule, 'nullable', 'string', 'max:255'],
            'price' => [$requiredRule, 'required', 'numeric', 'min:0'],
            'compare_at_price' => [$nullableRule, 'nullable', 'numeric', 'min:0'],
            'cost_price' => [$nullableRule, 'nullable', 'numeric', 'min:0'],
            'stock_quantity' => [$nullableRule, 'nullable', 'integer', 'min:0'],
            'is_active' => [$nullableRule, 'nullable', 'boolean'],
            'published_at' => [$nullableRule, 'nullable', 'date'],
            'details' => [$nullableRule, 'nullable', 'array'],
            'details.description' => ['nullable', 'string'],
            'details.weight' => ['nullable', 'numeric', 'min:0'],
            'details.width' => ['nullable', 'numeric', 'min:0'],
            'details.height' => ['nullable', 'numeric', 'min:0'],
            'details.length' => ['nullable', 'numeric', 'min:0'],
            'details.brand' => ['nullable', 'string', 'max:255'],
            'details.material' => ['nullable', 'string', 'max:255'],
            'details.meta_title' => ['nullable', 'string', 'max:255'],
            'details.meta_description' => ['nullable', 'string', 'max:255'],
            'details.attributes' => ['nullable', 'array'],
        ];

        return $request->validate($rules);
    }
}
