@extends('dashboard')

@section('suahtvc')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Chỉnh Sửa Hình Thức Vận Chuyển</h3>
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

    <form method="POST" action="{{ route('capnhat.htvc', $hinhthucvanchuyen->id) }}">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="htvc">Tên</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $hinhthucvanchuyen->Ten }}" placeholder="Tên">
            </div>

            <div class="form-group">
                <label for="htvc">Phí Ship</label>
                <input type="text" class="form-control" id="GiaTien" name="GiaTien" value="{{ $hinhthucvanchuyen->GiaTien }}" placeholder="Phí Vận Chuyển">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection