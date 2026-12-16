<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount([
            'products' => fn ($query) => $query->active(),
        ])->with([
            'products' => fn ($query) => $query->active()->latest()->limit(1),
        ])->get();

        $latestProducts = Product::with('category')
            ->active()
            ->latest()
            ->take(4)
            ->get();

        $bestSellers = Product::with('category')
            ->active()
            ->withSum([
                'orderItems as total_sold' => fn ($query) => $query->whereHas(
                    'order',
                    fn ($orderQuery) => $orderQuery->where('order_status', '!=', Order::STATUS_CANCELLED)
                ),
            ], 'quantity')
            ->orderByRaw('COALESCE(total_sold, 0) DESC')
            ->latest()
            ->take(4)
            ->get();

        return view('home.index', compact('categories', 'latestProducts', 'bestSellers'));
    }

    public function catalog(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $query = Product::with('category')->active();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($categorySlug = $request->query('kategori')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if (is_numeric($request->query('min_harga'))) {
            $query->where('price', '>=', (float) $request->query('min_harga'));
        }

        if (is_numeric($request->query('max_harga'))) {
            $query->where('price', '<=', (float) $request->query('max_harga'));
        }

        $sort = $request->query('urutkan', 'terbaru');
        match ($sort) {
            'termurah' => $query->orderBy('price', 'asc'),
            'termahal' => $query->orderBy('price', 'desc'),
            'terlaris' => $query->withSum([
                'orderItems as total_sold' => fn ($q) => $q->whereHas(
                    'order',
                    fn ($oq) => $oq->where('order_status', '!=', Order::STATUS_CANCELLED)
                ),
            ], 'quantity')->orderByRaw('COALESCE(total_sold, 0) DESC')->latest(),
            default => $query->latest(),
        };

        $products = $query->paginate(6)->withQueryString();

        return view('products.index', compact('products', 'categories', 'sort'));
    }

    public function show(Product $product): View
    {
        if ($product->status !== Product::STATUS_ACTIVE) {
            abort(404);
        }

        $product->load('category');

        $relatedProducts = Product::with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    public function about(): View
    {
        return view('home.about');
    }

    public function contact(): View
    {
        return view('home.contact');
    }
}
