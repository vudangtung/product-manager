@extends('layout.master')

@section('content')

<div class="card shadow-lg border-0 p-4">

    <!-- Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold">
            <i class="bi bi-pencil-square"></i> Chỉnh sửa sản phẩm
        </h4>

        <a href="/products" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Quay lại
        </a>
    </div>

    <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <!-- Tên -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control shadow-sm"
                       value="{{ $product->name }}">
            </div>

            <!-- Giá -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Giá</label>
                <input type="number" name="price" class="form-control shadow-sm"
                       value="{{ $product->price }}">
            </div>

            <!-- Số lượng -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Số lượng</label>
                <input type="number" name="quantity" class="form-control shadow-sm"
                       value="{{ $product->quantity }}">
            </div>

            <!-- Danh mục -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Danh mục</label>
                <select name="category_id" class="form-select shadow-sm">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}"
                            {{ $product->category_id == $c->id ? 'selected' : '' }}>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Ảnh hiện tại -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Ảnh hiện tại</label><br>
                <img src="{{ asset('storage/'.$product->image) }}"
                     width="120"
                     class="rounded shadow-sm border">
            </div>

            <!-- Upload ảnh mới -->
            <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold">Đổi ảnh</label>
                <input type="file" name="image" class="form-control shadow-sm">
            </div>

        </div>

        <!-- Buttons -->
        <div class="mt-3">
            <button class="btn btn-primary px-4 shadow">
                <i class="bi bi-check-circle"></i> Cập nhật
            </button>

            <a href="/products" class="btn btn-outline-secondary px-4">
                Hủy
            </a>
        </div>

    </form>
</div>

@endsection