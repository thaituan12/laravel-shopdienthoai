@extends('dashboard')
@section('suamau')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Màu</h3>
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

    <form method="POST" action="{{ route('capnhat.mau', ['id' => $mausac->id]) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="danhmuc">Tên Màu</label>
                <input type="text" class="form-control" id="TenMau" name="TenMau" value="{{ $mausac->TenMau }}" placeholder="Tên Màu">
            </div>
            <div class="form-group">
                <label for="danhmuc">Mô tả</label>
                <textarea name="MoTa" class="form-control">{{ $mausac->MoTa }}</textarea>
            </div>

        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection