@extends('dashboard')
@section('chitietphieunhap')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <section class="breadcrumb-section section-b-space py-3 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="mb-2">Chi Tiết Phiếu Nhập</h3>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-b-space cart-section order-details-table py-4">
            <div class="container">
                <div class="row g-4">
                    <!-- Bảng sản phẩm -->
                    <div class="col-md-12 mb-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Sản Phẩm Đã Nhập</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hình ảnh</th>
                                            <th>Tên sản phẩm</th>
                                            <th>Màu</th>
                                            <th>Phiên bản</th>
                                            <th>Giá nhập vào</th>
                                            <th>Số lương nhập</th>
                                            <th>Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($chitietphieunhap as $ct)
                                        <tr>
                                            <td><img src="{{ asset('/' . $ct->bienthe->sanpham->firstImage->TenAnh) }}" width="60" class="rounded" /></td>
                                            <td>{{ $ct->bienthe->sanpham->Ten }}</td>
                                            <td>{{ $ct->bienthe->mausac->TenMau ?? 'Không rõ' }}</td>
                                            <td>{{ $ct->bienthe->dungluong->DungLuong ?? 'Không rõ' }}</td>
                                            <td>{{ number_format($ct->DonGiaNhap, 0, ',', '.') }} đ</td>
                                            <td>{{ $ct->SoLuongNhap }}</td>
                                            <td>{{ number_format($ct->DonGiaNhap * $ct->SoLuongNhap, 0, ',', '.') }} đ</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="6" class="text-end fw-bold">Tổng tiền nhập:</td>
                                            <td class="fw-bold text-danger">
                                                {{ number_format($tongtien, 0, ',', '.') }} đ
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Chi tiết giao hàng và thanh toán -->
                    <div class="col-md-12">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Thông Tin Phiếu Nhập</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled mb-3">
                                    <li><strong>Mã phiếu nhâp: </strong>{{$phieunhap->id}}</li>
                                    <li><strong>Người nhập: </strong>{{$phieunhap->nguoinhap->HoTen}} </li>
                                    <li><strong>Thời gian nhập: </strong>{{ \Carbon\Carbon::parse($phieunhap->ThoiGianNhap)->format('d/m/Y H:i' ) }}</li>
                                    <li><strong>Nhà cung cấp: </strong>{{$phieunhap->nhacungcap->Ten?? 'No'}}</li>
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>


@endsection

