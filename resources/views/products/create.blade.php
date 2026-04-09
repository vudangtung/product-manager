@extends('layout.master')

@section('content')

<div class="card shadow-lg p-4">
    <h4 class="mb-4">
        <i class="bi bi-plus-circle"></i> Thêm sản phẩm
    </h4>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">

            <div class="col-md-6 mb-3">
                <label class="form-label">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Giá</label>
                <input type="number" name="price" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Số lượng</label>
                <input type="number" name="quantity" class="form-control" required min="1">
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Danh mục</label>
                <select name="category_id" class="form-select">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label class="form-label">Hình ảnh</label>
                <input type="file" name="image" class="form-control">
            </div>

        </div>

        <button class="btn btn-success mt-3">
            <i class="bi bi-save"></i> Lưu
        </button>
    </form>
</div>

@endsection