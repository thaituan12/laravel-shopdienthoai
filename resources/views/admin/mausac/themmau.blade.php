@extends('dashboard')
@section('themmau')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Màu</h3>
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
                <label for="danhmuc">Tên Màu</label>
                <input type="text" class="form-control" id="TenMau" name="TenMau" value="{{ old('TenMau') }}" placeholder="Tên Màu">
            </div>
            <div class="form-group">
                <label for="mota">Mô tả</label>
                <textarea name="MoTa" class="form-control">{{ old('MoTa') }}</textarea>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm</button>
        </div>
    </form>
</div>
@endsection