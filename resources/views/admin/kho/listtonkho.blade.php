@extends('dashboard')
@section('tonkho')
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

    <form action="{{ route('listtonkho') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm sản phẩm" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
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
            <div class="row align-items-center">
                <!-- Cột trái: Thống kê -->
                <div class="col-md-8">
                    <h6 class="m-0 font-weight-bold text-primary">Tồn kho</h6>
                    <div class="font-weight-bold text-primary">Số mặt hàng: {{ $tongSanPham }}</div>
                    <div class="font-weight-bold text-primary">Số lượng: {{ $tongSoLuongTon }} </div>
                    <div class="font-weight-bold text-primary">Sản phẩm sắp hết: {{ $soLuongSapHet }} </div>
                    <div class="font-weight-bold text-primary">Sản phẩm hết hàng: {{ $soLuongHetHang }} </div>
                </div>
                <!-- Cột phải: Nút -->
                <div class="col-md-4 text-md-end text-start mt-3 mt-md-0">
                    <a href="{{ route('listphieunhap') }}" class="btn btn-primary btn-icon-split float-right">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span class="text">Danh sách phiếu nhập</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Tên sản phẩm</th>
                            <th>Màu sắc</th>
                            <th>Phiên bản</th>
                            <th>SL tồn</th>
                            <th>SL đã bán</th>
                            <th>Trạng thái</th>
                            <th>Ngày cập nhật</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tonkho as $k)
                        <tr>
                            <td>{{ $k->id }}</td>
                            @php $bt = $k->bienthe; @endphp
                            <td>{{ $bt?->sanpham?->Ten ?? 'Không có' }}</td>
                            <td>{{ $bt?->mausac?->TenMau ?? 'Không có' }}</td>
                            <td>{{ $bt?->dungluong?->DungLuong ?? 'Không có' }}</td>
                            <td>{{ $k->SoLuongTon}}</td>
                            <td>{{ $k->SoLuongBan}}</td>
                            <td><strong>{{ $k->TrangThai }}</strong></td>
                            <td>
                                {{ $k->updated_at ? \Carbon\Carbon::parse($k->NgayCapNhat)->format('d/m/Y H:i') : 'Chưa có' }}
                            </td>
                             <td>
                                <a href="{{ route('tao.phieunhap') }}" class="btn btn-sm btn-primary" title="Nhập thêm">
                                    <i class="fa-solid fa-pen-to-square"></i> Nhập thêm
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $tonkho->links('pagination.default') }}
        </div>
    </div>

</div>
<!-- /.container-fluid -->
@endsection