@extends('dashboard')

@section('thembienthe')
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Thêm Thông Biến Thể Sản Phẩm</h1>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Form to Add Technical Specification -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('tao.bienthe') }}" method="POST">
                @csrf
                <input type="hidden" name="id_SanPham" value="{{ $sanpham->id }}">

                <div class="form-group">
                    <label for="product_name">Sản phẩm</label>
                    <input type="text" id="product_name" class="form-control" value="{{ $sanpham->Ten }}" disabled>
                </div>

                <div class="form-group">
                    <label for="id_DanhMuc">Phiên bản</label>
                    <select class="form-control" id="id_DungLuong" name="id_DungLuong" required>
                        @foreach($dungluong as $d)
                        <option value="{{ $d->id }}" {{ old('id_DungLuong') == $d->id ? 'selected' : '' }}>
                            {{ $d->DungLuong }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label for="id_DanhMuc">Màu Sắc</label>
                    <select class="form-control" id="id_MauSac" name="id_MauSac" required>
                        @foreach($mausac as $mc)
                        <option value="{{ $mc->id }}" {{ old('id_MauSac') == $mc->id ? 'selected' : '' }}>
                            {{ $mc->TenMau }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="Gia">Giá</label>
                        <input type="text" class="form-control" id="Gia" name="Gia" placeholder="Giá" value="{{ old('Gia')}}">
                    </div>
                </div>
                    <button type="submit" class="btn btn-primary">Thêm</button>
                </div>
            </form>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const giaInput = document.getElementById("Gia");

    giaInput.addEventListener("input", function (e) {
        // Loại bỏ tất cả ký tự không phải số
        let value = this.value.replace(/\D/g, '');

        // Format lại thành kiểu 100.000
        this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    });
});
</script>
@endsection
