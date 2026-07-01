<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
            Admin Dashboard
        </a>

        <div>
            <a href="{{ route('admin.products') }}" class="btn btn-primary btn-sm">
                จัดการสินค้า
            </a>

            <a href="{{ route('shop') }}" class="btn btn-outline-light btn-sm">
                หน้าร้าน
            </a>

            <a href="{{ route('admin.logout') }}" class="btn btn-danger btn-sm">
                ออกจากระบบ
            </a>
        </div>
    </div>
</nav>

<div class="container">

    <h3 class="mb-4">Dashboard ผู้ดูแลระบบ</h3>

    <div class="row mb-4">

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-primary">
                <div class="card-body text-center">
                    <h5>สินค้า</h5>
                    <h2 class="text-primary">{{ $totalProducts }}</h2>
                    <p class="text-muted mb-0">รายการ</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-success">
                <div class="card-body text-center">
                    <h5>ประเภทสินค้า</h5>
                    <h2 class="text-success">{{ $totalTypes }}</h2>
                    <p class="text-muted mb-0">ประเภท</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-info">
                <div class="card-body text-center">
                    <h5>คำสั่งซื้อ</h5>
                    <h2 class="text-info">{{ $totalOrders }}</h2>
                    <p class="text-muted mb-0">รายการ</p>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card shadow-sm border-danger">
                <div class="card-body text-center">
                    <h5>ยอดขายรวม</h5>
                    <h2 class="text-danger">{{ number_format($totalSales, 2) }}</h2>
                    <p class="text-muted mb-0">บาท</p>
                </div>
            </div>
        </div>

    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white">
            เมนูผู้ดูแลระบบ
        </div>

        <div class="card-body">
            <a href="{{ route('admin.products') }}" class="btn btn-primary">
                จัดการสินค้า
            </a>

            <a href="{{ route('orders') }}" class="btn btn-info">
                รายการสั่งซื้อ
            </a>

            <a href="{{ route('shop') }}" class="btn btn-secondary">
                กลับหน้าร้าน
            </a>
        </div>
    </div>

</div>

</body>
</html>