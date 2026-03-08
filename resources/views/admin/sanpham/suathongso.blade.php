@extends('dashboard')
@section('suathongso')
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Sửa Thông Số Kỹ Thuật Sản Phẩm</h1>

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
            <h6 class="m-0 font-weight-bold text-primary">Sửa Thông Số Kỹ Thuật</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('capnhat.thongso', $thongso->id) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Tên thông số</label>
                    <input type="text" class="form-control" id="TenThongSo" name="TenThongSo" value="{{ $thongso->TenThongSo }}">
                </div>
                <div class="form-group">
                    <label for="description">Mô tả thông số</label>
                    <textarea class="form-control" id="MoTaThongSo" name="MoTaThongSo" rows="3" >{{ $thongso->MoTaThongSo }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </form>
        </div>
    </div>
</div>
<!-- /.container-fluid -->
@endsection
