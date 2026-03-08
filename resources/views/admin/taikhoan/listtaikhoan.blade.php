@extends('dashboard')
@section('listtaikhoan')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
    </div>
@endif
@if (session('success_doimatkhau'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success_doimatkhau') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
    </div>
@endif
<form action="{{ route('listtaikhoan') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm tài khoản" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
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
            <h6 class="m-0 font-weight-bold text-primary">Tài khoản</h6>
            <a href="{{ route('trang.themtaikhoan') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm tài khoản</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên</th>
                            <th>Địa chỉ</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($user as $u)
                        <tr>
                            <td>{{$u->id}}</td>
                            <td>{{$u->HoTen}}</td>
                            <td>{{$u->DiaChi}}</td>
                            <td>{{$u->email}}</td>
                            <td>{{$u->SDT}}</td>
                            <td>
                                @if(!$u->hasRole('admin') || (auth()->user()->id == $u->id && auth()->user()->hasRole('admin')))
                                    <a href="{{ route('sua.taikhoan', ['id' => $u->id]) }}" class="btn btn-sm btn-primary" title="Sửa tài khoản">
                                        <i class="fa-solid fa-pen-to-square"></i> Sửa
                                    </a>
                                @endif

                                @if(!$u->hasRole('admin'))
                                    <a href="#" class="btn btn-sm btn-danger" title="Xóa tài khoản"
                                        onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $u->id }}').submit(); }">
                                        <i class=""></i> Xóa
                                    </a>
                                    <form id="delete-form-{{ $u->id }}" action="{{ route('xoa.taikhoan', ['id' => $u->id]) }}" method="POST" style="display: none;">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif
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