@extends('dashboard')
@section('listthuonghieu')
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


    <!-- Page Heading -->
    <!-- DataTales Example -->
    <form action="{{ route('listthuonghieu') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm thương hiệu" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
            <div class="input-group-append">
                <button class="btn btn-primary" type="submit">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Thương Hiệu</h6>
            <a href="{{ route('them.thuonghieu') }}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Thương Hiệu</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên thương hiệu</th>
                            <th>Mô tả thương hiệu</th>
                            <th>Logo</th>
                            <th>Địa chỉ website</th>
                            {{-- <th>Slug</th> --}}
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($thuonghieu as $th)
                        <tr>
                            <td>{{$th->id}}</td>
                            <td>{{$th->Ten}}</td>
                            <td>{{$th->MoTa}}</td>
                            <td><img src="{{ asset('/' . $th->Logo) }}" style="width:3rem;" alt="logo"></td>
                            <td>{{$th->Website}}</td>
                            {{-- <td>{{$th->br_slug}}</td> --}}
                           <td>
                            <a href="{{ route('sua.thuonghieu', ['id' => $th->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $th->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $th->id }}" action="{{ route('xoa.thuonghieu', ['id' => $th->id]) }}" method="POST" style="display: none;">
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