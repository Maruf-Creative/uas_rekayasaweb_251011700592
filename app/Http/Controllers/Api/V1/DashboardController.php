<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Http\Resources\ProductResource;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function summary(Request $request): JsonResponse
    {
        $user = $request->user();

        $latestProducts = Product::with('category')
            ->active()
            ->latest()
            ->take(4)
            ->get();

        if ($user->isAdmin()) {
            $recentOrders = Order::with(['user', 'items'])->latest()->take(5)->get();

            return response()->json([
                'success' => true,
                'message' => 'Ringkasan dashboard admin berhasil diambil.',
                'data' => [
                    'role' => 'admin',
                    'metrics' => [
                        'total_products' => Product::count(),
                        'total_categories' => Category::count(),
                        'total_customers' => User::where('role', User::ROLE_CUSTOMER)->count(),
                        'total_orders' => Order::count(),
                        'total_revenue' => (float) Order::where('order_status', '!=', Order::STATUS_CANCELLED)->sum('total_price'),
                    ],
                    'latest_products' => ProductResource::collection($latestProducts),
                    'recent_orders' => OrderResource::collection($recentOrders),
                ],
            ], 200);
        }

        $myOrders = Order::with('items')
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan dashboard pelanggan berhasil diambil.',
            'data' => [
                'role' => 'customer',
                'metrics' => [
                    'total_orders' => Order::where('user_id', $user->id)->count(),
                    'active_orders' => Order::where('user_id', $user->id)
                        ->whereIn('order_status', [Order::STATUS_PENDING, Order::STATUS_PROCESSING, Order::STATUS_SHIPPED])
                        ->count(),
                    'total_spent' => (float) Order::where('user_id', $user->id)
                        ->where('order_status', '!=', Order::STATUS_CANCELLED)
                        ->sum('total_price'),
                    'available_products' => Product::active()->count(),
                ],
                'latest_products' => ProductResource::collection($latestProducts),
                'recent_orders' => OrderResource::collection($myOrders),
            ],
        ], 200);
    }
}
