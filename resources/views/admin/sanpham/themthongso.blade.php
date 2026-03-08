@extends('dashboard')

@section('themthongso')
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Thêm Thông Số Kỹ Thuật</h1>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form to Add Technical Specification -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('tao.thongso') }}" method="POST">
                @csrf
                <input type="hidden" name="idSanPham" value="{{ $sanpham->id }}">
                <div class="form-group">
                    <label for="product_name">Sản phẩm</label>
                    <input type="text" id="product_name" class="form-control" value="{{ $sanpham->Ten }}" disabled>
                </div>
                <div class="form-group">
                    <label for="name">Tên thông số</label>
                    <input type="text" name="TenThongSo" id="TenThongSo" class="form-control">
                </div>
                <div class="form-group">
                    <label for="description">Mô tả thông số</label>
                    <textarea name="MoTaThongSo" id="MoTaThongSo" class="form-control"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Thêm</button>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection