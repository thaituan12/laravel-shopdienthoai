@extends('dashboard')
@section('suahinhanh')
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
<!-- Begin Page Content -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Sửa Hình Ảnh Sản Phẩm</h1>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sửa Hình Ảnh</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('capnhat.hinhanh', $hinhanh->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="img_url">Hình ảnh</label>
                    <input type="file" class="form-control-file" id="TenAnh" name="TenAnh">
                    <img src="{{ asset('/' . $hinhanh->TenAnh) }}" style="width:10rem;" alt="Ảnh sản phẩm">
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
