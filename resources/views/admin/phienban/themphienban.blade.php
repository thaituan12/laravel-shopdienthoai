@extends('dashboard')
@section('themphienban')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Phiên Bản</h3>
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
                <label for="danhmuc">Tên Phiên Bản</label>
                <input type="text" class="form-control" id="DungLuong" name="DungLuong" value="{{ old('DungLuong') }}" placeholder="Tên Phiên Bản">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm</button>
        </div>
    </form>
</div>
@endsection