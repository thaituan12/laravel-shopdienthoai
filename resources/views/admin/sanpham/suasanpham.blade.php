@extends('dashboard')
@section('suasanpham')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Sản phẩm</h3>
    </div>
     @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('capnhat.sanpham', ['id' => $sanpham->id]) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="Ten">Tên sản phẩm</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $sanpham->Ten }}" placeholder="Tên Sản Phẩm">
            </div>

            <div class="form-group">
                <label for="MoTa">Mô tả</label>
                <textarea name="MoTa" class="form-control">{{ $sanpham->MoTa }}</textarea>
            </div>

            <div class="form-group">
                <label for="id_DanhMuc">Danh mục</label>
                <select name="id_DanhMuc" class="form-control">
                    @foreach($danhmuc as $danhmuc)
                    <option value="{{ $danhmuc->id }}" {{ $sanpham->id_DanhMuc == $danhmuc->id ? 'selected' : '' }}>
                        {{ $danhmuc->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="id_ThuongHieu">Thương hiệu</label>
                <select name="id_ThuongHieu" class="form-control">
                    @foreach($thuonghieu as $thuonghieu)
                    <option value="{{ $thuonghieu->id }}" {{ $sanpham->id_ThuongHieu == $thuonghieu->id ? 'selected' : '' }}>
                        {{ $thuonghieu->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection