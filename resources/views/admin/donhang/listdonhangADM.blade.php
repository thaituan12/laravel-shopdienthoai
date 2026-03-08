@extends('dashboard')
@section('listdonhang')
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
    <form action="{{ route('listdonhang') }}" method="GET" class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control bg-light border-0 small" placeholder="Tìm đơn hàng" aria-label="Search" aria-describedby="basic-addon2" value="{{ request()->input('keyword') }}">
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
            <h6 class="m-0 font-weight-bold text-primary">Đơn hàng</h6>
            
        </div>
        <div class="card-body">
            <div class="table-responsive">  
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Mã</th>
                            {{-- <th>Id khách hàng</th> --}}
                            <th>Tên khách hàng </th>
                            {{-- <th>Số điện thoại</th> --}}
                            <th style="width: 200px;">Địa chỉ</th>
                            {{-- <th>Mã giảm giá</th>
                            <th>Phương thức thanh toán</th>
                            <th>Hình thức vận chuyển</th> --}}
                            <th colspan="2">Lịch sử trạng thái</th>
                            <th>Xem chi tiết</th>
                            {{-- <th>Trạng thái</th> --}}
                            <th>Tổng đơn hàng</th>
                            <th>Hành Động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donhang as $or)
                        <tr>
                            <td>{{$or->id}}</td>
                            {{-- <td>{{$or->id_NguoiMua}}</td> --}}
                            <td>{{$or->TenNguoiMua}}</td>
                            {{-- <td>{{$or->SoDienThoai}}</td> --}}
                            <td>{{$or->DiaChi}}</td>
                            {{-- <td>{{ optional($donhang)->MaGiamGia ?? 'Không áp dụng' }}</td>
                            <td>{{$or->phuongthucthanhtoan->Ten}}</td>
                            <td>{{$or->hinhthucvanchuyen->Ten}}</td> --}}

                            <td colspan="2"> {{-- Gộp 2 cột "Trạng thái" + "Thời gian duyệt" lại --}}
                            <ul style="list-style: none; padding-left: 0; margin: 0;">
                                @php
                                    $trangthaiMap = [
                                        0 => 'Khách hàng đã hủy',
                                        1 => 'Chờ xác nhận',
                                        2 => 'Đã từ chối',
                                        3 => 'Đã xác nhận',
                                        4 => 'Đã thanh toán',
                                        5 => 'Giao hàng',
                                        6 => 'Đã hoàn thành',
                                        7 => 'Đã hoàn trả',
                                    ];
                                @endphp
                                @foreach($or->lichsudonghang as $log)
                                    <li>
                                        <strong>{{ $trangthaiMap[$log->trang_thai] ?? 'Không rõ' }}:</strong>
                                        {{ \Carbon\Carbon::parse($log->thoi_gian)->format('d/m/Y H:i') }}
                                    </li>
                                @endforeach
                            </ul>
                        </td>
                        <td>
                            <a href="{{ route('ct.donhang', ['id' => $or->id]) }}" class="btn btn-sm btn-primary" title="Xem đơn hàng">
                                Xem đơn
                            </a>
                        </td>
                        {{-- <td>{{$trangthaiMap[$or->TrangThai]}}</td> --}}
                        <td>{{ number_format($or->TongSoTien, 0, ',', '.') }} đ</td>
                        <td>
                            <div class="d-flex gap-2  flex-wrap">
                                @if($or->TrangThai == 1)
                                <div>
                                        <a href="{{ route('xacnhan.donhang', ['id' => $or->id]) }}" class=" btn btn-sm btn-primary " title="Xác nhận">
                                        <i ></i> Xác nhận
                                    </a>
                                    <a href="{{ route('tuchoi.donhang', ['id' => $or->id]) }}" class="btn btn-sm btn-danger" title="Hủy đơn">
                                        <i class="fa-solid fa-xmark"></i> Từ chối
                                    </a>
                                </div>
                                
                                @elseif($or->TrangThai == 3 || $or->TrangThai == 4)
                                    <a href="{{ route('danggiao.donhang', ['id' => $or->id]) }}" class="btn btn-sm btn-primary" title="Đang giao hàng">
                                        <i></i> Giao hàng
                                    </a>

                                @elseif($or->TrangThai == 5)
                                    <div>
                                        <a href="{{ route('hoanthanh.donhang', ['id' => $or->id]) }}" class="btn btn-sm btn-primary" title="Hoàn thành">
                                            <i class="fa-solid fa-square-check"></i> Hoàn thành
                                        </a>
                                        <a href="{{ route('hoantra.donhang', ['id' => $or->id]) }}" class="btn btn-sm btn-danger" title="Hoàn trả">
                                            <i class="fa-solid fa-rotate-left"></i> Hoàn trả
                                        </a>
                                    </div>

                                @elseif($or->TrangThai == 2)
                                    <strong><p class="mt-1 mb-0 text-danger">ĐÃ TỪ CHỐI </p></strong>

                                @elseif($or->TrangThai == 6)
                                    <strong><p class="mt-1 mb-0 text-success">ĐÃ HOÀN THÀNH</p></strong>

                                @elseif($or->TrangThai == 7)
                                    <strong><p class="mt-1 mb-0 text-danger">ĐÃ HOÀN TRẢ</p></strong>

                                @elseif($or->TrangThai == 0)
                                    <strong><p class="mt-1 mb-0 text-danger">KHÁCH HÀNG ĐÃ HỦY</p></strong>
                                @endif
                            </div>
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