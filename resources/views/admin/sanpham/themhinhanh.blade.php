@extends('dashboard')
@section('themhinhanh')
<h1 class="h3 mb-2 text-gray-800">Thêm Hình Ảnh Sản Phẩm</h1>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form action="{{ route('tao.hinhanh') }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
        <div class="card-body">
             <input type="hidden" name="id_SanPham" value="{{ $sanpham->id }}">
            <div class="form-group">
                <label for="images">Ảnh sản phẩm</label>
                <input type="file" class="form-control" id="hinhanh" name="hinhanh[]" multiple>
                <small class="form-text text-muted">Tối đa 4 ảnh.</small>
                <div id="image-error" class="text-danger mt-2"></div>
            </div>


        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm</button>
        </div>
    </form>
</div>
@endsection