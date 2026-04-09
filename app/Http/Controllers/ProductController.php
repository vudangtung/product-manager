<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller; // Dòng này cực kỳ quan trọng

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->keyword) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        if ($request->sort == 'asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'desc') {
            $query->orderBy('price', 'desc');
        }

        $products = $query->paginate(5);

        return view('products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

   public function store(Request $request)
{
    // 1. Lấy dữ liệu và nhớ ĐỪNG QUÊN 'quantity'
    $data = $request->only(['name', 'price', 'quantity', 'category_id', 'description']);

    // 2. Xử lý ảnh
    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    // 3. Lưu vào database
    Product::create($data);

    return redirect()->route('products.index')->with('success', 'Thêm thành công');
}

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        // 1. Kiểm tra dữ liệu đầu vào
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->except('_token');

        // 2. Xử lý file ảnh (Nếu có ảnh mới thì cập nhật)
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // 3. Cập nhật database
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Cập nhật thành công');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Xóa thành công');
    }
}