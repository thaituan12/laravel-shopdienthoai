@extends('dashboard')
@section('listbienthe')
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
    
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Biến thể Sản phẩm</h6>

            <a href="{{route('them.bienthe',['id'=>$sanpham->id])}}" class="btn btn-primary btn-icon-split float-right">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Thêm Biến Thể</span>
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Sản phẩm</th>
                            <th>Phiên bản</th>
                            <th>Màu sắc</th>
                            <th>Giá</th>
                            <th>Số lượng</th>
                            <th>Số lượng đã bán</th>
                            
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bienthe as $s)
                        <tr>
                            <td>{{$s->id}}</td>
                            <td>{{ $s->sanpham->Ten ?? 'rỗng'}}</td>
                            <td>{{ $s->dungluong->DungLuong ??'rỗng'}}</td>
                            <td>{{ $s->mausac->TenMau ??'rỗng'}}</td>
                            <td>{{ number_format($s->Gia) }} đ</td>
                            <td>{{ $s->SoLuong }}</td>
                            <td>{{$s->SoLuongDaBan}}</td>
                            <td>
                                <a href="{{ route('sua.bienthe', ['id' => $s->id]) }}" class="btn btn-sm btn-primary" title="Sửa sản phẩm">
                                    <i class="fa-solid fa-pen-to-square"></i> Sửa
                                </a>
                                
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $s->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>

                                <form id="delete-form-{{ $s->id }}" action="{{ route('xoa.bienthe', ['id' => $s->id]) }}" method="POST" style="display: none;">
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