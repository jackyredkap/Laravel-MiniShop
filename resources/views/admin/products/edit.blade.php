<!doctype html>
<html lang="th">
<head>
    <meta charset="utf-8">
    <title>แก้ไขสินค้า</title>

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
                กลับหน้าจัดการสินค้า
            </a>

            <a href="{{ route('admin.logout') }}" class="btn btn-danger btn-sm">
                ออกจากระบบ
            </a>
        </div>
    </div>
</nav>

<div class="container">

    <div class="card shadow">

        <div class="card-header bg-warning">
            แก้ไขสินค้า
        </div>

        <div class="card-body">

            <form method="post"
                  action="{{ route('admin.products.update', $product->id_prd) }}"
                  enctype="multipart/form-data">

                @csrf

                <div class="mb-3">
                    <label>ชื่อสินค้า</label>
                    <input type="text"
                           name="name_prd"
                           class="form-control"
                           value="{{ $product->name_prd }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>ประเภทสินค้า</label>

                    <select name="ref_id_type" class="form-control">
                        @foreach($types as $type)
                            <option value="{{ $type->id_type }}"
                                {{ $product->ref_id_type == $type->id_type ? 'selected' : '' }}>
                                {{ $type->name_type }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label>รายละเอียดสินค้า</label>
                    <textarea name="detail_prd"
                              class="form-control"
                              rows="4">{{ $product->detail_prd }}</textarea>
                </div>

                <div class="mb-3">
                    <label>ราคา</label>
                    <input type="number"
                           step="0.01"
                           name="price_prd"
                           class="form-control"
                           value="{{ $product->price_prd }}"
                           required>
                </div>

                <div class="mb-3">
                    <label>รูปสินค้าเดิม</label><br>

                    @if($product->photo_prd)
                        <img src="{{ asset('images/' . $product->photo_prd) }}"
                             width="120"
                             class="img-thumbnail mb-2">
                    @else
                        <p class="text-muted">ไม่มีรูปภาพ</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label>เปลี่ยนรูปสินค้า</label>
                    <input type="file"
                           name="photo_prd"
                           class="form-control">
                </div>

                <button class="btn btn-warning">
                    บันทึกการแก้ไข
                </button>

                <a href="{{ route('admin.products') }}"
                   class="btn btn-secondary">
                    ยกเลิก
                </a>

            </form>

        </div>

    </div>

</div>

</body>
</html>