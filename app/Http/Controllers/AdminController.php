<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $username = $request->username;
        $password = $request->password;

        if ($username == 'admin' && $password == '1234') {
            session()->put('admin_login', true);
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('admin.login')
            ->with('error', 'Username หรือ Password ไม่ถูกต้อง');
    }

    public function dashboard()
    {
        if (!session('admin_login')) {
        return redirect()->route('admin.login');
    }

    $totalProducts = \App\Product::count();
    $totalTypes = \App\ProductType::count();
    $totalOrders = \App\Order::count();
    $totalSales = \App\Order::sum('total_order');

    return view('admin.dashboard', compact(
        'totalProducts',
        'totalTypes',
        'totalOrders',
        'totalSales'
    ));
}

    public function logout()
    {
        session()->forget('admin_login');

        return redirect()->route('admin.login')
            ->with('success', 'ออกจากระบบเรียบร้อยแล้ว');
    }
}