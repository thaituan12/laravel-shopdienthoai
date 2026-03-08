@extends('dashboard')

@section('suanhacungcap')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Thương Hiệu</h3>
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

    <form method="POST" action="{{ route('capnhat.nhacungcap', $nhacungcap->id) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="thuonghieu">Tên nhà cung cấp</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $nhacungcap->Ten }}" placeholder="Tên Nhà Cung Cấp">
            </div>

            <div class="form-group">
                <label for="thuonghieu">Email</label>
                <input type="text" class="form-control" id="Email" name="Email" value="{{ $nhacungcap->Email }}" placeholder="Email">
            </div>

            <div class="form-group">
                <label for="thuonghieu">Số điện thoại</label>
                <input type="text" class="form-control" id="SDT" name="SDT" value="{{ $nhacungcap->SDT }}" placeholder="Số Điện Thoại">
            </div>

            <div class="form-group">
                <label for="thuonghieu">Địa chỉ</label>
                <input type="text" class="form-control" id="DiaChi" name="DiaChi" value="{{ $nhacungcap->DiaChi }}" placeholder="Địa Chỉ">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection