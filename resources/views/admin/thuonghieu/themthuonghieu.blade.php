@extends('dashboard')
@section('themthuonghieu')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Thương Hiệu</h3>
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

    <form action="{{ route('them.thuonghieu') }}" method="POST" enctype="multipart/form-data"novalidate>
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="name">Tên thương hiệu</label>
                <input type="text" class="form-control" id="Ten" name="Ten" placeholder="Tên Thương Hiệu" value="{{ old('Ten') }}">
            </div>
            <div class="form-group">
                <label for="description">Mô tả thương hiệu</label>
                <textarea class="form-control" id="MoTa" name="MoTa" rows="4" placeholder="Mô Tả">{{ old('MoTa') }}</textarea>
            </div>

            <div class="form-group">
                <label for="logo">Logo thương hiệu</label>
                <input type="file" class="form-control" id="Logo" name="Logo" placeholder="Logo">
            </div>
            <div class="form-group">
                <label for="website_url">Địa chỉ website</label>
                <input type="url" class="form-control" id="Website" name="Website" placeholder="Địa Chỉ Website" value="{{ old('Website') }}">
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Thêm</button>
            </div>
    </form>
</div>
@endsection