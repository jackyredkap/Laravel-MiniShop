<?php

namespace App\Http\Controllers;

use App\Product;
use App\Order;
use App\OrderDetail;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        $products = Product::with('type')->get();
        return view('shop.index', compact('products'));
    }

    public function addCart($id)
    {
        $cart = session()->get('cart', array());

        if (isset($cart[$id])) {
            $cart[$id]++;
        } else {
            $cart[$id] = 1;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart');
    }

    public function cart()
    {
        $cart = session('cart', array());
        $products = Product::whereIn('id_prd', array_keys($cart))->get();

        return view('shop.cart', compact('products', 'cart'));
    }

    public function removeCart($id)
    {
        $cart = session('cart', array());

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart');
    }

    public function checkout(Request $request)
    {
        $request->validate(array(
            'name_order' => 'required',
            'email_order' => 'required|email',
            'tel_order' => 'required',
            'address_order' => 'required',
        ));

        $cart = session('cart', array());

        if (empty($cart)) {
            return redirect()->route('cart');
        }

        $products = Product::whereIn('id_prd', array_keys($cart))->get();

        $total = 0;
        foreach ($products as $product) {
            $total += $product->price_prd * $cart[$product->id_prd];
        }

        $order = Order::create(array(
            'name_order' => $request->name_order,
            'email_order' => $request->email_order,
            'tel_order' => $request->tel_order,
            'address_order' => $request->address_order,
            'total_order' => $total,
            'date_order' => date('Y-m-d'),
        ));

        foreach ($products as $product) {
            OrderDetail::create(array(
                'ref_id_order' => $order->id_order,
                'ref_id_prd' => $product->id_prd,
                'number' => $cart[$product->id_prd],
                'price' => $product->price_prd,
            ));
        }

        session()->forget('cart');

        return redirect()->route('shop')->with('success', 'สั่งซื้อสำเร็จ');
    }

    public function orders()
    {
        $orders = Order::orderBy('id_order', 'desc')->get();
        return view('shop.orders', compact('orders'));
    }
}