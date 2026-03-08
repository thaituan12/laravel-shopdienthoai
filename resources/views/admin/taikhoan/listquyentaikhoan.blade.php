@extends('dashboard')
@section('listquyentaikhoan')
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
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Quyền Tài Khoản</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tài khoản</th>
                            <th>Quyền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($userrole as $ur)
                        <tr>
                            <td>{{ $ur->id }}</td>
                            <td>{{ $ur->user->HoTen }}</td>
                            <td>{{ $ur->role->display_name }}</td>
                            <td>
                                @if($ur->role->TenQuyen!='admin')
                                <a href="#" class="btn btn-sm btn-danger" title="Xóa sản phẩm"
                                    onclick="event.preventDefault(); if(confirm('Bạn có chắc muốn xóa?')) { document.getElementById('delete-form-{{ $ur->id }}').submit(); }">
                                    <i class="fa-solid fa-pen-to-square"></i> Xóa
                                </a>
                                <form id="delete-form-{{ $ur->id }}" action="{{ route('xoa.quyentaikhoan', ['id' => $ur->id]) }}" method="POST" style="display: none;">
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