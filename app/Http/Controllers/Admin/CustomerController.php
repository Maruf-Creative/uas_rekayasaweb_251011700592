<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', User::ROLE_CUSTOMER)
            ->withCount('orders')
            ->withSum([
                'orders as total_spent' => fn ($q) => $q->where('order_status', '!=', Order::STATUS_CANCELLED),
            ], 'total_price');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        if (! $customer->isCustomer()) {
            abort(404);
        }

        $orders = Order::with('items')
            ->where('user_id', $customer->id)
            ->latest()
            ->paginate(10);

        return view('admin.customers.show', compact('customer', 'orders'));
    }
}
