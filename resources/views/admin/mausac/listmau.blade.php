@extends('dashboard')
@section('listmau')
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

    <form action="{{ route('listmau') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm màu" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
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
            <h6 class="m-0 font-weight-bold text-primary">Màu Sắc</h6>
            <a href="{{ route('them.mau') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Màu</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên màu</th>
                            <th>Mô tả</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mausac as $m)
                        <tr>
                            <td>{{$m->id}}</td>
                            <td>{{$m->TenMau}}</td>
                            <td>{{$m->MoTa}}</td>
                            <td>
                                <a href="{{ route('sua.mau', ['id' => $m->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $m->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $m->id }}" action="{{ route('xoa.mau', ['id' => $m->id]) }}" method="POST" style="display: none;">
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