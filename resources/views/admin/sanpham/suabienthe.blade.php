@extends('dashboard')
@section('suabienthe')
<div class="card card-primary">
    <div class="card-header">
        <h1 class="h3 mb-2 text-gray-800">Sửa Thông Biến Thể Sản Phẩm</h1>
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

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('capnhat.bienthe', $bienthe->id) }}" method="POST">
                @csrf
                 <input type="hidden" name="id_SanPham" value="{{ $sanpham->id }}">
                <div class="form-group">
                    <label for="product_name">Sản phẩm</label>
                    <input type="text" id="product_name" class="form-control" value="{{ $sanpham->Ten }}" disabled>
                </div>
                <div class="form-group">
                    <label for="id_DungLuong">Phiển bản</label>
                    <select name="id_DungLuong" class="form-control">
                        @foreach($dungluong as $d)
                        <option value="{{ $d->id }}" {{ $bienthe->id_DungLuong == $d->id ? 'selected' : '' }}>
                            {{ $d->DungLuong }}
                        </option>
                        @endforeach
                    </select>
                </div>

                                <div class="form-group">
                    <label for="id_DanhMuc">Màu Sắc</label>
                    <select name="id_MauSac" class="form-control">
                        @foreach($mausac as $mausac)
                        <option value="{{ $mausac->id }}" {{ $bienthe->id_MauSac == $mausac->id ? 'selected' : '' }}>
                            {{ $mausac->TenMau }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="Gia">Giá</label>
                        <input type="text" class="form-control" id="Gia" name="Gia" placeholder="Giá" 
                            value="{{ old('Gia', number_format($bienthe->Gia, 0, '', '.')) }}">
                    </div>
                </div>
                
                    <button type="submit" class="btn btn-primary">Sửa</button>
                </div>
            </form>
        </div>
    </div>
</div>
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