@extends('layout.master')

@section('content')

<!-- Header -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold">
        <i class="bi bi-box-seam"></i> Quản lý sản phẩm
    </h4>

    <a href="{{ route('products.create') }}" class="btn btn-primary shadow">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </a>
</div>

<!-- Search + Sort -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-center">

            <div class="col-md-5">
                <input type="text" name="keyword" class="form-control shadow-sm"
                       placeholder="🔍 Tìm sản phẩm...">
            </div>

            <div class="col-md-3">
                <select name="sort" class="form-select shadow-sm">
                    <option value="">Sắp xếp</option>
                    <option value="asc">💰 Giá tăng</option>
                    <option value="desc">💸 Giá giảm</option>
                </select>
            </div>

            <div class="col-md-2">
                <button class="btn btn-success w-100 shadow">
                    <i class="bi bi-search"></i> Tìm
                </button>
            </div>

        </form>
    </div>
</div>

<!-- Table -->
<div class="card border-0 shadow-lg rounded-4">
    <div class="card-body">

        <table class="table align-middle text-center table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Tên</th>
                    <th>Giá</th>
                    <th>Danh mục</th>
                    <th>Hành động</th>
                </tr>
            </thead>

            <tbody>
            @foreach($products as $p)
                <tr>

                    <!-- Ảnh -->
                    <td>
                        <img src="{{ asset('storage/'.$p->image) }}"
                             style="width:70px; height:70px; object-fit:cover;"
                             class="rounded shadow-sm border">
                    </td>

                    <!-- Tên -->
                    <td class="fw-semibold">
                        {{ $p->name }}
                    </td>

                    <!-- Giá -->
                    <td>
                        <span class="badge bg-danger fs-6">
                            {{ number_format($p->price) }} đ
                        </span>
                    </td>

                    <!-- Danh mục -->
                    <td>
                        <span class="badge bg-info text-dark">
                            {{ $p->category->name }}
                        </span>
                    </td>

                    <!-- Hành động -->
                    <td>

                        <a href="{{ route('products.edit',$p->id) }}"
                           class="btn btn-warning btn-sm shadow-sm">
                            <i class="bi bi-pencil"></i>
                        </a>

                        <form action="{{ route('products.destroy',$p->id) }}"
                              method="POST"
                              style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button onclick="return confirm('Xóa không?')"
                                    class="btn btn-danger btn-sm shadow-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>

                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-3">
            {{ $products->links() }}
        </div>

    </div>
</div>

@endsection