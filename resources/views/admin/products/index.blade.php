<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>จัดการสินค้า</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">Admin Dashboard</a>

        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-light btn-sm">Dashboard</a>
            <a href="{{ route('shop') }}" class="btn btn-outline-light btn-sm">หน้าร้าน</a>
            <a href="{{ route('admin.logout') }}" class="btn btn-danger btn-sm">ออกจากระบบ</a>
        </div>
    </div>
</nav>

<div class="container">

    <div class="d-flex justify-content-between mb-3">
        <h3>จัดการสินค้า</h3>

        <a href="{{ route('admin.products.create') }}" class="btn btn-success">
            + เพิ่มสินค้า
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="80">รูป</th>
                        <th>ชื่อสินค้า</th>
                        <th>ประเภท</th>
                        <th class="text-end">ราคา</th>
                        <th class="text-center" width="180">จัดการ</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>
                                @if($product->photo_prd)
                                    <img src="{{ asset('images/' . $product->photo_prd) }}"
                                         width="70"
                                         height="70"
                                         style="object-fit:cover;">
                                @else
                                    ไม่มีรูป
                                @endif
                            </td>

                            <td>{{ $product->name_prd }}</td>

                            <td>
                                {{ $product->type ? $product->type->name_type : '-' }}
                            </td>

                            <td class="text-end">
                                {{ number_format($product->price_prd, 2) }} บาท
                            </td>

                            <td class="text-center">
                                <a href="{{ route('admin.products.edit', $product->id_prd) }}"
                                   class="btn btn-warning btn-sm">
                                    แก้ไข
                                </a>

                                <a href="{{ route('admin.products.delete', $product->id_prd) }}"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('ต้องการลบสินค้านี้หรือไม่?')">
                                    ลบ
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            @if($products->count() == 0)
                <div class="alert alert-info">
                    ยังไม่มีสินค้า
                </div>
            @endif

        </div>
    </div>

</div>

</body>
</html>