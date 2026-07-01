<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Product;
use App\ProductType;

class AdminProductController extends Controller
{
    public function index()
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $products = Product::with('type')->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $types = ProductType::all();

        return view('admin.products.create', compact('types'));
    }

    public function store(Request $request)
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $product = new Product();
        $product->name_prd = $request->name_prd;
        $product->ref_id_type = $request->ref_id_type;
        $product->detail_prd = $request->detail_prd;
        $product->price_prd = $request->price_prd;

        if ($request->hasFile('photo_prd')) {
            $file = $request->file('photo_prd');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $product->photo_prd = $filename;
        }

        $product->save();

        return redirect()->route('admin.products')->with('success', 'เพิ่มสินค้าเรียบร้อยแล้ว');
    }

    public function edit($id)
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $product = Product::findOrFail($id);
        $types = ProductType::all();

        return view('admin.products.edit', compact('product', 'types'));
    }

    public function update(Request $request, $id)
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $product = Product::findOrFail($id);
        $product->name_prd = $request->name_prd;
        $product->ref_id_type = $request->ref_id_type;
        $product->detail_prd = $request->detail_prd;
        $product->price_prd = $request->price_prd;

        if ($request->hasFile('photo_prd')) {
            $file = $request->file('photo_prd');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
            $product->photo_prd = $filename;
        }

        $product->save();

        return redirect()->route('admin.products')->with('success', 'แก้ไขสินค้าเรียบร้อยแล้ว');
    }

    public function delete($id)
    {
        if (!session('admin_login')) {
            return redirect()->route('admin.login');
        }

        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'ลบสินค้าเรียบร้อยแล้ว');
    }
}