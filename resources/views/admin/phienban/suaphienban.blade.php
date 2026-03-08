@extends('dashboard')
@section('suaphienban')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Phiên Bản</h3>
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

    <form method="POST" action="{{ route('capnhat.phienban', ['id' => $phienban->id]) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="danhmuc">Tên Phiên Bản</label>
                <input type="text" class="form-control" id="DungLuong" name="DungLuong" value="{{ $phienban->DungLuong }}" placeholder="Tên Phiên Bản">
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection