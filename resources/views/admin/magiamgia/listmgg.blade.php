@extends('dashboard')
@section('listmgg')
<!-- Begin Page Content -->
<div class="container-fluid">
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

    <form action="{{ route('listmgg') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm mã giảm giá" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>

    <!-- Page Heading -->
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Mã Giảm Giá</h6>
            <a href="{{ route('them.mgg') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Mã Giảm Giá</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Mã Giảm</th>
                            <th>Ngày Bắt Đầu</th>
                            <th>Ngày Kết Thúc</th>
                            <th>Số Lượt Sử Dụng</th>
                            <th>% Giảm</th>
                            <th>Loại Giảm Giá</th>
                            <th>Thông Tin Áp Dụng</th>
                             <th>Trạng Thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($magiamgia as $dc)
                        <tr>
                            <td>{{ $dc->id }}</td>
                            <td>{{ $dc->Ma }}</td>
                            <td>{{ $dc->NgayBatDau }}</td>
                            <td>{{ $dc->NgayKetThuc }}</td>
                            <td>{{ $dc->SoLuotSuDung }}</td>
                            <td>{{ $dc->PhanTramGiam }}</td>
                            <td>
                                @if($dc->PhanLoai == 'danhmuc')
                                Danh Mục
                                @elseif($dc->PhanLoai == 'thuonghieu')
                                Thương Hiệu
                                @elseif($dc->PhanLoai == 'sanpham')
                                Sản Phẩm
                                @else
                                Không xác định
                                @endif
                            </td>
                            <td>
                                @if($dc->PhanLoai == 'danhmuc')
                                {{ $dc->danhmuc->Ten ?? 'N/A' }}
                                @elseif($dc->PhanLoai == 'thuonghieu')
                                {{ $dc->thuonghieu->Ten ?? 'N/A' }}
                                {{ $dc->sanpham->Ten ?? 'N/A' }}
                                @elseif($dc->PhanLoai == 'sanpham')
                                {{ $dc->sanpham->Ten ?? 'N/A' }}
                                @else
                                Không áp dụng
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('capnhattrangthai.mgg', ['id' => $dc->id]) }}" method="POST">
                                    @csrf
                                    <select name="TrangThai" onchange="this.form.submit()" class="form-control form-control-sm">
                                        <option value="0" {{ $dc->TrangThai == 0 ? 'selected' : '' }}>Ẩn</option>
                                        <option value="1" {{ $dc->TrangThai == 1 ? 'selected' : '' }}>Hiện</option>
                                    </select>
                                </form>
                            </td>

                            <td>
                                <a href="{{ route('sua.mgg', ['id' => $dc->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $dc->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $dc->id }}" action="{{ route('xoa.mgg', ['id' => $dc->id]) }}" method="POST" style="display: none;">
                                     @csrf
                                     @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection