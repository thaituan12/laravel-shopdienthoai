@extends('dashboard')
@section('listnhacungcap')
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

<form action="{{ route('listnhacungcap') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
    <div class="input-group">
        <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm nhà cung cấp" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">
                <i class="fas fa-search fa-sm"></i>
            </button>
        </div>
    </div>
</form>
<div class="container-fluid">

    <!-- Page Heading -->
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Nhà Cung Cấp</h6>
            <a href="{{ route('them.nhacungcap') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Nhà Cung Cấp</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên nhà cung cấp</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Địa chỉ</th>
                            {{-- <th>Slug</th> --}}
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($nhacungcap as $ncc)
                        <tr>
                            <td>{{$ncc->id}}</td>
                            <td>{{$ncc->Ten}}</td>
                            <td>{{$ncc->Email}}</td>
                            <td>{{$ncc->SDT}}</td>
                            <td>{{$ncc->DiaChi}}</td>
                            {{-- <td>{{$ncc->sup_slug}}</td> --}}
                            <td>
                                <a href="{{ route('sua.nhacungcap', ['id' => $ncc->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $ncc->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $ncc->id }}" action="{{ route('xoa.nhacungcap', ['id' => $ncc->id]) }}" method="POST" style="display: none;">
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