<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function index()
    {
        $products = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name')
            ->orderBy('products.name')
            ->get();

        $totalCount    = DB::table('products')->count();
        $filteredCount = $products->count();

        return view('products.index', compact('products', 'totalCount', 'filteredCount'));
    }

    public function search(Request $request)
    {
        $query = DB::table('products')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->select('products.*', 'categories.name as category_name');

        if ($request->filled('search')) {
            $query->where('products.name', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->sort === 'asc') {
            $query->orderBy('products.price', 'asc');
        } elseif ($request->sort === 'desc') {
            $query->orderBy('products.price', 'desc');
        } else {
            $query->orderBy('products.name', 'asc');
        }

        $products      = $query->get();
        $totalCount    = DB::table('products')->count();
        $filteredCount = $products->count();

        return view('products.index', compact('products', 'totalCount', 'filteredCount'));
    }

    public function apiShow($id)
    {
        $product = Product::with('category')->find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $product,
        ]);
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        Log::info('New product submitted via form', [
            'name'         => $request->name,
            'category_id'  => $request->category_id,
            'price'        => $request->price,
            'stock'        => $request->stock,
            'submitted_at' => now()->toDateTimeString(),
        ]);

        $product = Product::create($validated);

        session([
            'product_created'   => true,
            'submitted_product' => array_merge($product->toArray(), [
                'category_name' => Category::find($product->category_id)?->name,
            ]),
        ]);

        session()->flash('success', 'Product "' . $product->name . '" created successfully!');

        return redirect()->route('products.confirmation');
    }

    public function confirmation()
    {
        if (!session('product_created')) {
            return redirect()->route('products.create');
        }

        $submittedProduct = session('submitted_product');

        return view('products.confirmation', compact('submittedProduct'));
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price'       => 'required|numeric|min:0',
            'stock'       => 'required|integer|min:0',
        ]);

        $product->update($validated);

        session()->flash('success', 'Product "' . $product->name . '" updated successfully!');

        return redirect()->route('products.show', $product->id);
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        $product->delete();

        session()->flash('success', 'Product "' . $name . '" deleted successfully!');

        return redirect()->route('products.index');
    }

    public function dashboard()
    {
        $totalCategories = Category::count();
        $totalProducts   = Product::count();
        $totalStock      = Product::sum('stock');

        $latestProducts = Product::with('category')
            ->latest()
            ->take(5)
            ->get();

        $categoriesWithProducts = Category::with('products')->get();

        return view('dashboard.index', compact(
            'totalCategories',
            'totalProducts',
            'totalStock',
            'latestProducts',
            'categoriesWithProducts'
        ));
    }
}
