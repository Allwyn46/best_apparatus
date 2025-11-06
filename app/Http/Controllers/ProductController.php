<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // public function index(){
    //     return view('product.product');
    // }

    public function index(Request $request)
    {
        $categoryId = $request->query('category_id'); // Get the category ID from the query parameter

        if ($categoryId) {
            // Fetch products for the selected category
            $products = Product::where('category_id', $categoryId)->get();
        } else {
            // Fetch all products if no category is selected
            $products = Product::all();
        }

        return view('product.product', compact('products'));
    }


    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id); // Eager load the category
        return view('product.view', compact('product')); // Ensure the variable is named 'product'
    }
    

    public function getCategories()
    {
        $categories = Category::select('id', 'category_name')->get();
        return response()->json($categories);
    }
    public function viewProductsByCategory($category_id)
{
    // Fetch products associated with the selected category
    $products = Product::where('category_id', $category_id)->get();

    // Pass the products to the view
    return view('product.product', compact('products'));
}
    
}
