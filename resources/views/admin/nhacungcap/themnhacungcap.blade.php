@extends('dashboard')
@section('themnhacungcap')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Nhà Cung Cấp</h3>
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


    <form method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="name">Tên Nhà Cung Cấp</label>
                <input type="text" class="form-control" id="Ten" name="Ten" placeholder="Tên Nhà Cung Cấp" value="{{ old('Ten') }}">
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="text" class="form-control" id="Email" name="Email" placeholder="Email" value="{{ old('Email') }}">
            </div>
            <div class="form-group">
                <label for="phone">Số Điện Thoại</label>
                <input type="text" class="form-control" id="SDT" name="SDT" placeholder="Số Điện Thoại" value="{{ old('SDT') }}">
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <input type="text" class="form-control" id="DiaChi" name="DiaChi" placeholder="Địa chỉ" value="{{ old('DiaChi') }}">
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Thêm</button>
            </div>
    </form>
</div>
@endsection