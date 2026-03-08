@extends('dashboard')
@section('thongsokythuat')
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
<div class="container-fluid">

    <!-- Page Heading -->
    <!-- DataTales Example -->
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Thông Số Kỹ Thuật Sản phẩm</h6>

            <a href="{{route('them.thongso',['id'=>$sanpham->id])}}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Thông Số</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Sản phẩm</th>
                            <th>Tên thông số</th>
                            <th>Mô tả thông số</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($thongso as $s)
                        <tr>
                            <td>{{$s->id}}</td>
                            <td>{{$s->idSanPham}}</td>
                            <td>{{$s->TenThongSo}}</td>
                            <td>{{$s->MoTaThongSo}}</td>
                            <td>
                                <a href="{{ route('sua.thongso', ['id' => $s->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $s->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $s->id }}" action="{{ route('xoa.thongso', ['id' => $s->id]) }}" method="POST" style="display: none;">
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