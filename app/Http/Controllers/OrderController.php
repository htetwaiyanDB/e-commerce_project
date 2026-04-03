<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $orders = Order::with(['details', 'user'])
            ->when(! $user->is_admin, function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->string('status')->toString());
            })
            ->latest()
            ->paginate((int) $request->input('per_page', 15));

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'string', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:50'],
            'currency' => ['nullable', 'string', 'size:3'],
            'notes' => ['nullable', 'string'],

            'shipping_address_line1' => ['required', 'string', 'max:255'],
            'shipping_address_line2' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['nullable', 'string', 'max:255'],
            'shipping_postal_code' => ['nullable', 'string', 'max:50'],
            'shipping_country' => ['required', 'string', 'size:2'],

            'billing_address_line1' => ['nullable', 'string', 'max:255'],
            'billing_address_line2' => ['nullable', 'string', 'max:255'],
            'billing_city' => ['nullable', 'string', 'max:255'],
            'billing_state' => ['nullable', 'string', 'max:255'],
            'billing_postal_code' => ['nullable', 'string', 'max:50'],
            'billing_country' => ['nullable', 'string', 'size:2'],

            'shipping_total' => ['nullable', 'numeric', 'min:0'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
            'items.*.discount_total' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax_total' => ['nullable', 'numeric', 'min:0'],
            'items.*.meta' => ['nullable', 'array'],
        ]);

        $user = $request->user();

        $order = DB::transaction(function () use ($validated, $user) {
            $items = $validated['items'];
            $productIds = collect($items)->pluck('product_id')->unique()->all();
            $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

            $subtotal = 0.0;
            $discountTotal = 0.0;
            $taxTotal = 0.0;
            $detailsToCreate = [];

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $quantity = (int) $item['quantity'];
                $unitPrice = isset($item['unit_price']) ? (float) $item['unit_price'] : (float) $product->price;
                $lineDiscount = (float) ($item['discount_total'] ?? 0);
                $lineTax = (float) ($item['tax_total'] ?? 0);
                $lineSubtotal = $unitPrice * $quantity;
                $lineTotal = $lineSubtotal - $lineDiscount + $lineTax;

                $subtotal += $lineSubtotal;
                $discountTotal += $lineDiscount;
                $taxTotal += $lineTax;

                $detailsToCreate[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_total' => $lineDiscount,
                    'tax_total' => $lineTax,
                    'line_total' => $lineTotal,
                    'meta' => $item['meta'] ?? null,
                ];
            }

            $shippingTotal = (float) ($validated['shipping_total'] ?? 0);
            $grandTotal = $subtotal - $discountTotal + $taxTotal + $shippingTotal;

            $orderData = $validated;
            unset($orderData['items']);

            $billingAddressLine1 = $orderData['billing_address_line1'] ?? $orderData['shipping_address_line1'];
            $billingAddressLine2 = $orderData['billing_address_line2'] ?? $orderData['shipping_address_line2'] ?? null;
            $billingCity = $orderData['billing_city'] ?? $orderData['shipping_city'];
            $billingState = $orderData['billing_state'] ?? $orderData['shipping_state'] ?? null;
            $billingPostalCode = $orderData['billing_postal_code'] ?? $orderData['shipping_postal_code'] ?? null;
            $billingCountry = $orderData['billing_country'] ?? $orderData['shipping_country'];

            $order = Order::create([
                ...$orderData,
                'user_id' => $user->id,
                'order_number' => $this->generateOrderNumber(),
                'currency' => strtoupper($orderData['currency'] ?? 'USD'),
                'subtotal' => $subtotal,
                'discount_total' => $discountTotal,
                'tax_total' => $taxTotal,
                'shipping_total' => $shippingTotal,
                'grand_total' => $grandTotal,
                'billing_address_line1' => $billingAddressLine1,
                'billing_address_line2' => $billingAddressLine2,
                'billing_city' => $billingCity,
                'billing_state' => $billingState,
                'billing_postal_code' => $billingPostalCode,
                'billing_country' => $billingCountry,
                'placed_at' => now(),
            ]);

            $order->details()->createMany($detailsToCreate);

            return $order->load(['details.product', 'user']);
        });

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => $order,
        ], 201);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        $this->authorizeOrderAccess($request, $order);

        return response()->json([
            'data' => $order->load(['details.product', 'user']),
        ]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['sometimes', 'string', 'max:50'],
            'payment_status' => ['sometimes', 'string', 'max:50'],
            'shipping_status' => ['sometimes', 'string', 'max:50'],
            'notes' => ['sometimes', 'nullable', 'string'],
            'paid_at' => ['sometimes', 'nullable', 'date'],
            'shipped_at' => ['sometimes', 'nullable', 'date'],
        ]);

        $order->update($validated);

        return response()->json([
            'message' => 'Order updated successfully.',
            'data' => $order->load(['details.product', 'user']),
        ]);
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json([
            'message' => 'Order deleted successfully.',
        ]);
    }

    private function authorizeOrderAccess(Request $request, Order $order): void
    {
        $user = $request->user();

        if ($user->is_admin) {
            return;
        }

        abort_if($order->user_id !== $user->id, 403, 'Forbidden. You cannot access this order.');
    }

    private function generateOrderNumber(): string
    {
        return 'ORD-'.now()->format('YmdHis').'-'.Str::upper(Str::random(5));
    }
}
