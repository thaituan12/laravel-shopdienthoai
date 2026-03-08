@extends('dashboard')
@section('themmgg')
<div class="d-flex justify-content-center">
    <div class="card card-primary" style="width: 50%;">
        <div class="card-header text-center">
            <h3 class="card-title">Thêm Mã Giảm Giá</h3>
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

        <form action="{{ route('them.mgg') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="code">Mã</label>
                    <input type="text" class="form-control w-auto" id="Ma" name="Ma" placeholder="Mã">
                </div>
                <div class="form-group">
                    <label for="start">Ngày Bắt Đầu</label>
                    <input type="date" class="form-control w-auto" id="NgayBatDau" name="NgayBatDau">
                </div>
                <div class="form-group">
                    <label for="end">Ngày Kết Thúc</label>
                    <input type="date" class="form-control w-auto" id="NgayKetThuc" name="NgayKetThuc">
                </div>
                <div class="form-group">
                    <label for="times">Số Lượt Sử Dụng</label>
                    <input type="number" class="form-control w-auto" id="SoLuotSuDung" name="SoLuotSuDung" placeholder="Số Lượt Sử Dụng">
                </div>
                <div class="form-group">
                    <label for="percent">% Giảm</label>
                    <input type="number" class="form-control w-auto" id="PhanTramGiam" name="PhanTramGiam" placeholder="% Giảm">
                </div>
                <div class="form-group">
                    <label for="type">Loại Giảm Giá</label>
                    <select class="form-control w-auto" id="PhanLoai" name="PhanLoai">
                        <option value="">Chọn loại giảm giá</option>
                        <option value="danhmuc">Danh Mục</option>
                        <option value="thuonghieu">Thương Hiệu</option>
                        <option value="sanpham">Sản Phẩm</option>
                    </select>
                </div>
                <div class="form-group" id="danhmuc-field" style="display: none;">
                    <label for="category_id">Danh Mục</label>
                    <select class="form-control w-auto" id="id_DanhMuc" name="id_DanhMuc">
                        <option value="">Chọn danh mục</option>
                        <!-- Loop through categories -->
                        @foreach ($danhmuc as $danhmuc)
                        <option value="{{ $danhmuc->id }}">{{ $danhmuc->Ten }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" id="thuonghieu-field" style="display: none;">
                    <label for="brand_id">Thương Hiệu</label>
                    <select class="form-control w-auto" id="id_ThuongHieu" name="id_ThuongHieu">
                        <option value="">Chọn thương hiệu</option>
                        <!-- Loop through brands -->
                        @foreach ($thuonghieu as $thuonghieu)
                        <option value="{{ $thuonghieu->id }}">{{ $thuonghieu->Ten }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" id="sanpham-field" style="display: none;">
                    <label for="product_id">Sản Phẩm</label>
                    <select class="form-control w-auto" id="id_SanPham" name="id_SanPham">
                        <option value="">Chọn sản phẩm</option>
                        <!-- Loop through products -->
                        @foreach ($sanpham as $sanpham)
                        <option value="{{ $sanpham->id }}">{{ $sanpham->Ten }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('PhanLoai').addEventListener('change', function() {
        var PhanLoai = this.value;
        document.getElementById('danhmuc-field').style.display = 'none';
        document.getElementById('thuonghieu-field').style.display = 'none';
        document.getElementById('sanpham-field').style.display = 'none';

        if (PhanLoai === 'danhmuc') {
            document.getElementById('danhmuc-field').style.display = 'block';
        } else if (PhanLoai === 'thuonghieu') {
            document.getElementById('thuonghieu-field').style.display = 'block';
        } else if (PhanLoai === 'sanpham') {
            document.getElementById('sanpham-field').style.display = 'block';
        }
    });
</script>
@endsection