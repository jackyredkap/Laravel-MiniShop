<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>ตะกร้าสินค้า</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('shop') }}">Laravel Shop</a>

        <div>
            <a href="{{ route('shop') }}" class="btn btn-outline-light btn-sm">หน้าแรก</a>
            <a href="{{ route('cart') }}" class="btn btn-warning btn-sm">ตะกร้าสินค้า</a>
            <a href="{{ route('orders') }}" class="btn btn-info btn-sm">รายการสั่งซื้อ</a>
        </div>
    </div>
</nav>

<div class="container">

    <h3 class="mb-4">ตะกร้าสินค้า</h3>

    @php $total = 0; @endphp

    @if($products->count() > 0)

        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>สินค้า</th>
                            <th class="text-center">จำนวน</th>
                            <th class="text-end">ราคา</th>
                            <th class="text-end">รวม</th>
                            <th class="text-center">จัดการ</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($products as $product)
                            @php
                                $qty = $cart[$product->id_prd];
                                $sum = $qty * $product->price_prd;
                                $total += $sum;
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $product->name_prd }}</strong>
                                </td>

                                <td class="text-center">
                                    {{ $qty }}
                                </td>

                                <td class="text-end">
                                    {{ number_format($product->price_prd, 2) }} บาท
                                </td>

                                <td class="text-end">
                                    {{ number_format($sum, 2) }} บาท
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('cart.remove', $product->id_prd) }}"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('ต้องการลบสินค้านี้ออกจากตะกร้าหรือไม่?')">
                                        ลบสินค้า
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">ยอดรวมทั้งหมด</th>
                            <th class="text-end text-danger">
                                {{ number_format($total, 2) }} บาท
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>

            </div>
        </div>

        <div class="card shadow-sm mb-5">
            <div class="card-header bg-primary text-white">
                ข้อมูลผู้สั่งซื้อ
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        กรุณากรอกข้อมูลให้ครบและถูกต้อง
                    </div>
                @endif

                <form method="post" action="{{ route('checkout') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">ชื่อผู้สั่งซื้อ</label>
                        <input type="text" name="name_order" class="form-control"
                               value="{{ old('name_order') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">อีเมล</label>
                        <input type="email" name="email_order" class="form-control"
                               value="{{ old('email_order') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">เบอร์โทร</label>
                        <input type="text" name="tel_order" class="form-control"
                               value="{{ old('tel_order') }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">ที่อยู่จัดส่ง</label>
                        <textarea name="address_order" class="form-control" rows="4">{{ old('address_order') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success">
                        ยืนยันสั่งซื้อ
                    </button>

                    <a href="{{ route('shop') }}" class="btn btn-secondary">
                        เลือกซื้อสินค้าต่อ
                    </a>
                </form>

            </div>
        </div>

    @else

        <div class="alert alert-info">
            ยังไม่มีสินค้าในตะกร้า
        </div>

        <a href="{{ route('shop') }}" class="btn btn-primary">
            กลับไปเลือกสินค้า
        </a>

    @endif

</div>

</body>
</html>