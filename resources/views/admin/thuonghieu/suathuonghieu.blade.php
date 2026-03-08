@extends('dashboard')

@section('suathuonghieu')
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

    <form method="POST" action="{{ route('capnhat.thuonghieu', $thuonghieu->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label for="thuonghieu">Tên Thương Hiệu</label>
                <input type="text" class="form-control" id="Ten" name="Ten" value="{{ $thuonghieu->Ten }}" placeholder="Tên Thương Hiệu">
            </div>

            <div class="form-group">
                <label for="mota">Mô tả</label>
                <textarea name="MoTa" class="form-control" placeholder="Mô Tả">{{ $thuonghieu->MoTa }}</textarea>
            </div>

            <div class="form-group">
                <label for="logo">Logo:</label><br>
                <img src="{{ asset($thuonghieu->Logo) }}" alt="Logo" style="max-width: 200px;">
                <input type="file" class="form-control-file mt-2" id="Logo" name="Logo">
                <small class="text-muted">Chọn file ảnh mới để cập nhật logo (nếu cần).</small>
            </div>

            <div class="form-group">
                <label for="Website">Địa chỉ website</label>
                <input type="text" class="form-control" id="Website" name="Website" value="{{ $thuonghieu->Website }}" placeholder="Địa Chỉ Website">
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Lưu Thay Đổi</button>
        </div>
    </form>
</div>
@endsection