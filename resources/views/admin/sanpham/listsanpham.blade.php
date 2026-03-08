@extends('dashboard')
@section('listdanhmuc')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('listsanpham') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm sản phẩm" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-search fa-sm"></i>
            </button>
        </div>
    </div>
</form>
<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sản Phẩm</h6>
            <span class="m-0 font-weight-bold text-primary">Tổng: {{ $tongSanPham }} sản phẩm</span>
            <a href="{{ route('them.sanpham') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Sản Phẩm</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th style="width: 5%;">Mã</th>
                            <th style="width: 15%;">Tên sản phẩm</th>
                            <th style="width: 30%;">Mô tả</th>
                            <th style="width: 10%;">Danh mục</th>
                            <th style="width: 10%;">Thương hiệu</th>
                            <th style="width: 10%;">Trạng Thái</th>
                            <th style="width: 10%;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sanpham as $sp)
                        <tr>
                            <td>{{ $sp->id }}</td>
                            <td>{{ $sp->Ten }}</td>
                            <td>{{ $sp->MoTa }}</td>
                            
                            {{-- <td>{{ $sp->SoLuongDaBan }}</td> --}}
                            <td>{{ $sp->danhmuc->Ten ?? 'Không có' }}</td>
                            <td>{{ $sp->thuonghieu->Ten ?? 'Không có' }}</td>
                            <td>
                                <form action="{{ route('capnhattrangthai.sanpham', ['id' => $sp->id]) }}" method="POST">
                                    @csrf
                                    <select name="TrangThai" onchange="this.form.submit()" class="form-control form-control-sm">
                                        <option value="0" {{ $sp->TrangThai == 0 ? 'selected' : '' }}>Ẩn</option>
                                        <option value="1" {{ $sp->TrangThai == 1 ? 'selected' : '' }}>Hiển thị</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('sua.sanpham', ['id' => $sp->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $sp->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>
                                <form id="delete-form-{{ $sp->id }}" action="{{ route('xoa.sanpham', ['id' => $sp->id]) }}" method="POST" style="display: none;">
                                     @csrf
                                     @method('DELETE')
                                </form>
                                <a href="{{ route('listanh', ['id' => $sp->id]) }}" class="btn btn-sm btn-success" title="Xem hình ảnh">
                                    <i class="fa-solid fa-pen-to-square"></i> Hình
                                </a>

                                <a href="{{ route('sanpham.thongso', ['id' => $sp->id]) }}" class="btn btn-sm btn-info" title="Thông số kỹ thuật">
                                    <i class="fa-solid fa-pen-to-square"></i> Thông số
                                </a>
                                <a href="{{ route('sanpham.bienthe', ['id' => $sp->id]) }}" class="btn btn-sm btn-warning" title="Biến thể sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Biến thể
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $sanpham->links('pagination.default') }}
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection