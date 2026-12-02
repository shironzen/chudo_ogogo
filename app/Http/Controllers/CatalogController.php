<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Manufacturer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category.parent', 'manufacturer', 'variants']);

        // Поиск, фильтры и сортировка работают ТОЛЬКО для авторизованных 
        if (Auth::check()) {
            // Поиск по названию
            if ($request->filled('search')) {
                $query->where('name', 'ILIKE', '%' . $request->search . '%');
            }

            // Фильтр по категории/подкатегории
            if ($request->filled('category_id')) {
                $query->where('category_id', $request->category_id);
            }

            // Фильтр по производству
            if ($request->filled('manufacturer_id')) {
                $query->where('manufacturer_id', $request->manufacturer_id);
            }

            // Фильтр по доступному размеру (количество > 0)
            if ($request->filled('size')) {
                $query->whereHas('variants', function ($q) use ($request) {
                    $q->where('size', $request->size)->where('stock', '>', 0);
                });
            }

            // Сортировка по цене
            if ($request->sort === 'price_asc') {
                $query->orderBy('price', 'asc');
            } elseif ($request->sort === 'price_desc') {
                $query->orderBy('price', 'desc');
            }
        }

        $products = $query->get();
        $categories = Category::whereNotNull('parent_id')->get();
        $manufacturers = Manufacturer::all();

        return view('catalog.index', compact('products', 'categories', 'manufacturers'));
    }
}