@extends('dashboard')
@section('themsanpham')
<div class="card card-primary">
    <div class="card-header">
        <h3 class="card-title text-center">Thêm Sản Phẩm</h3>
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
    <form action="{{ route('them.sanpham') }}" method="POST" enctype="multipart/form-data" id="product-form">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="Ten">Tên sản phẩm</label>
                <input type="text" class="form-control" id="Ten" name="Ten" placeholder="Tên Sản Phẩm" value="{{ old('Ten')}}">
            </div>
            <div class="form-group">
                <label for="MoTa">Mô tả sản phẩm</label>
                <textarea class="form-control" id="MoTa" name="MoTa" rows="5" placeholder="Mô Tả">{{ old('MoTa') }}</textarea>
            </div>
            <div class="form-group">
                <label for="id_DanhMuc">Danh mục</label>
                <select class="form-control" id="id_DanhMuc" name="id_DanhMuc" required>
                    @foreach($danhmuc as $cat)
                    <option value="{{ $cat->id }}" {{ old('id_DanhMuc') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="id_ThuongHieu">Thương hiệu</label>
                <select class="form-control" id="id_ThuongHieu" name="id_ThuongHieu" required>
                    @foreach($thuonghieu as $br)
                    <option value="{{ $br->id }}" {{ old('id_ThuongHieu') == $br->id ? 'selected' : '' }}>
                        {{ $br->Ten }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="images">Ảnh sản phẩm</label>
                <input type="file" class="form-control" id="hinhanh" name="hinhanh[]" multiple>
                <small class="form-text text-muted">Tối đa 4 ảnh.</small>
                <div id="image-error" class="text-danger mt-2"></div>
            </div>


        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Thêm</button>
        </div>
    </form>
</div>

@endsection