<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>ร้านค้าออนไลน์ Laravel</title>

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

    <h3 class="mb-4">รายการสินค้า</h3>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if($product->photo_prd)
                        <img src="{{ asset('images/' . $product->photo_prd) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @else
                        <div class="bg-secondary text-white text-center p-5">
                            ไม่มีรูปภาพ
                        </div>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name_prd }}</h5>

                        <p class="text-muted mb-1">
                            ประเภท:
                            {{ $product->type ? $product->type->name_type : '-' }}
                        </p>

                        <p class="card-text">
                            {{ $product->detail_prd }}
                        </p>

                        <h5 class="text-danger">
                            {{ number_format($product->price_prd, 2) }} บาท
                        </h5>
                    </div>

                    <div class="card-footer bg-white">
                        <form method="post" action="{{ route('cart.add', $product->id_prd) }}">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                ใส่ตะกร้า
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach
    </div>

</div>

</body>
</html>