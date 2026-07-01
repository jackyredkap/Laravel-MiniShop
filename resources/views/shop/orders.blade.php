<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>รายการสั่งซื้อ</title>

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

    <h3 class="mb-4">รายการสั่งซื้อ</h3>

    <div class="card shadow-sm">
        <div class="card-header bg-info text-white">
            รายการสั่งซื้อทั้งหมด
        </div>

        <div class="card-body">

            @if($orders->count() > 0)

                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th class="text-center">เลขที่</th>
                            <th>ชื่อผู้สั่งซื้อ</th>
                            <th>อีเมล</th>
                            <th>เบอร์โทร</th>
                            <th>ที่อยู่</th>
                            <th class="text-end">ยอดรวม</th>
                            <th class="text-center">วันที่</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td class="text-center">{{ $order->id_order }}</td>
                                <td>{{ $order->name_order }}</td>
                                <td>{{ $order->email_order }}</td>
                                <td>{{ $order->tel_order }}</td>
                                <td>{{ $order->address_order }}</td>
                                <td class="text-end text-danger fw-bold">
                                    {{ number_format($order->total_order, 2) }} บาท
                                </td>
                                <td class="text-center">{{ $order->date_order }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else

                <div class="alert alert-info">
                    ยังไม่มีรายการสั่งซื้อ
                </div>

            @endif

        </div>
    </div>

</div>

</body>
</html>