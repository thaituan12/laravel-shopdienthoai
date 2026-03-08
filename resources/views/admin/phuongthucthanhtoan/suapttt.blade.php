@extends('dashboard')

@section('suapttt')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Phương Thức Thanh Toán</h3>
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

    <form method="POST" action="{{ route('capnhat.pttt', $phuongthucthanhtoan->id) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="pttt">Tên Phương Thức</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $phuongthucthanhtoan->Ten }}" placeholder="Tên Phương Thức Thanh Toán">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection