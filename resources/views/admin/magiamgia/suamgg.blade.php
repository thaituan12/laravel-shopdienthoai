@extends('dashboard')
@section('suamgg')
<div class="d-flex justify-content-center">
    <div class="card card-primary" style="width: 50%;">
        <div class="card-header text-center">
            <h3 class="card-title">Sửa Mã Giảm Giá</h3>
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

        <form action="{{ route('capnhat.mgg', $magiamgia->id) }}" method="POST">
            @csrf
            @method('PUT')
           <div class="card-body">
                <div class="form-group">
                    <label for="code">Mã</label>
                    <input type="text" class="form-control w-auto" id="Ma" name="Ma" placeholder="Mã" value="{{ $magiamgia->Ma }}">
                </div>

                <div class="form-group">
                    <label for="start">Ngày Bắt Đầu</label>
                    <input type="date" class="form-control w-auto" id="NgayBatDau" name="NgayBatDau" value="{{ $magiamgia->NgayBatDau }}">
                </div>

                <div class="form-group">
                    <label for="end">Ngày Kết Thúc</label>
                    <input type="date" class="form-control w-auto" id="NgayKetThuc" name="NgayKetThuc" value="{{ $magiamgia->NgayKetThuc }}">
                </div>

                <div class="form-group">
                    <label for="times">Số Lượt Sử Dụng</label>
                    <input type="text" class="form-control w-auto" id="SoLuotSuDung" name="SoLuotSuDung" placeholder="Số Lượt Sử Dụng" value="{{ $magiamgia->SoLuotSuDung }}">
                </div>

                <div class="form-group">
                    <label for="percent">% Giảm</label>
                    <input type="text" class="form-control w-auto" id="PhanTramGiam" name="PhanTramGiam" placeholder="% Giảm" value="{{ $magiamgia->PhanTramGiam }}">
                </div>

                <div class="form-group">
                    <label for="type">Loại Giảm Giá</label>
                    <select class="form-control w-auto" id="PhanLoai" name="PhanLoai">
                        <option value="">Chọn loại giảm giá</option>
                        <option value="danhmuc" {{ $magiamgia->PhanLoai == 'danhmuc' ? 'selected' : '' }}>Danh Mục</option>
                        <option value="thuonghieu" {{ $magiamgia->PhanLoai == 'thuonghieu' ? 'selected' : '' }}>Thương Hiệu</option>
                        <option value="sanpham" {{ $magiamgia->PhanLoai == 'sanpham' ? 'selected' : '' }}>Sản Phẩm</option>
                    </select>
                </div>

                <div class="form-group" id="danhmuc-field" style="{{ $magiamgia->PhanLoai == 'danhmuc' ? '' : 'display: none;' }}">
                    <label for="category_id">Danh Mục</label>
                    <select class="form-control w-auto" id="id_DanhMuc" name="id_DanhMuc">
                        <option value="">Chọn danh mục</option>
                        @foreach ($danhmuc as $item)
                            <option value="{{ $item->id }}" {{ $magiamgia->id_DanhMuc == $item->id ? 'selected' : '' }}>{{ $item->Ten }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="thuonghieu-field" style="{{ $magiamgia->PhanLoai == 'thuonghieu' ? '' : 'display: none;' }}">
                    <label for="brand_id">Thương Hiệu</label>
                    <select class="form-control w-auto" id="id_ThuongHieu" name="id_ThuongHieu">
                        <option value="">Chọn thương hiệu</option>
                        @foreach ($thuonghieu as $item)
                            <option value="{{ $item->id }}" {{ $magiamgia->id_ThuongHieu == $item->id ? 'selected' : '' }}>{{ $item->Ten }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group" id="sanpham-field" style="{{ $magiamgia->PhanLoai == 'sanpham' ? '' : 'display: none;' }}">
                    <label for="product_id">Sản Phẩm</label>
                    <select class="form-control w-auto" id="id_SanPham" name="id_SanPham">
                        <option value="">Chọn sản phẩm</option>
                        @foreach ($sanpham as $item)
                            <option value="{{ $item->id }}" {{ $magiamgia->id_SanPham == $item->id ? 'selected' : '' }}>{{ $item->Ten }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Cập Nhật</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('PhanLoai').addEventListener('change', function () {
        let value = this.value;
        document.getElementById('danhmuc-field').style.display = 'none';
        document.getElementById('thuonghieu-field').style.display = 'none';
        document.getElementById('sanpham-field').style.display = 'none';

        if (value === 'danhmuc') {
            document.getElementById('danhmuc-field').style.display = 'block';
        } else if (value === 'thuonghieu') {
            document.getElementById('thuonghieu-field').style.display = 'block';
        } else if (value === 'sanpham') {
            document.getElementById('sanpham-field').style.display = 'block';
        }
    });
</script>
@endsection