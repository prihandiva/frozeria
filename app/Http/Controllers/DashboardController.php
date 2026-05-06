<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('category_id', $request->category);
        }

        $products = $query->get();
        $categories = Category::all();

        $totalProducts = Product::count();
        $lowStock = Product::whereColumn('stock', '<=', 'minimum_stock')->where('stock', '>', 0)->count();
        $outOfStock = Product::where('stock', 0)->count();

        return view('dashboard.index', compact('products', 'categories', 'totalProducts', 'lowStock', 'outOfStock'));
    }
}
