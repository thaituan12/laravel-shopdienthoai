@extends('dashboard')
@section('listphieunhap')
<!-- Begin Page Content -->
<div class="container-fluid">
    @if(session('success'))
    <div style="color: green;">
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div style="color: red;">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('listphieunhap') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm kiếm" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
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
            <h6 class="m-0 font-weight-bold text-primary">Danh Sách Phiếu Nhập</h6>
            <span class="m-0 font-weight-bold text-primary">Tổng: {{ $tongphieunhap}} Phiếu</span>
            <a href="{{ route('tao.phieunhap') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tạo phiếu nhập</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên người nhập</th>
                            <th>Ghi chú</th>
                            <th>Ngày nhập</th>
                            <th>Xem Chi Tiết</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($phieunhap as $p)
                        <tr>
                            <td>{{ $p->id }}</td>
                            <td>{{ $p->nguoinhap->HoTen}}</td>
                            <td>{{ $p->GhiChu??'Không có' }}</td>
                            <td>
                                {{ $p->NgayNhap ? \Carbon\Carbon::parse($p->NgayNhap)->format('d/m/Y H:i') : 'Chưa có' }}
                            </td>
                            <td>
                                <a href="{{ route('ct.phieunhap', ['id' => $p->id]) }}" class="btn btn-sm btn-primary" title="Nhập thêm">
                                    <i class="fa-solid fa-pen-to-square"></i> Xem
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $phieunhap->links('pagination.default') }}
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection