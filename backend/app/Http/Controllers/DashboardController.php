<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $booksCount = Book::count();

        $categoriesCount = Category::count();

        $ordersCount = Order::count();

        $preparingOrders = Order::where('status', Order::STATUS_PREPARING)->count();

        $sentOrders = Order::where('status', Order::STATUS_SENT)->count();

        $receivedOrders = Order::where('status', Order::STATUS_RECEIVED)->count();

        $rejectedOrders = Order::where('status', Order::STATUS_REJECTED)->count();

        $cancelledOrders = Order::where('status', Order::STATUS_CANCELLED)->count();

        $unpaidOrders = Order::where('payment_status', Order::PAYMENT_UNPAID)->count();

        $latestOrders = Order::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'booksCount',
            'categoriesCount',
            'ordersCount',
            'preparingOrders',
            'sentOrders',
            'receivedOrders',
            'rejectedOrders',
            'cancelledOrders',
            'unpaidOrders',
            'latestOrders'
        ));
    }
}
