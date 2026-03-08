@extends('dashboard')

@section('xemchitiet')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <section class="breadcrumb-section section-b-space py-3 bg-light">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <h3 class="mb-2">Chi Tiết Đơn Hàng</h3>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-b-space cart-section order-details-table py-4">
            <div class="container">
                <div class="row g-4">
                    <!-- Bảng sản phẩm -->
                    <div class="col-md-8">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Sản phẩm đã đặt</h5>
                            </div>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Hình ảnh</th>
                                            <th>Tên sản phẩm</th>
                                            <th>SL</th>
                                            <th>Màu</th>
                                            <th>Phiên bản</th>
                                            <th>Thành tiền</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($orderdetail as $od)
                                        <tr>
                                            <td><img src="{{ asset('/' . $od->sanpham->firstImage->TenAnh) }}" width="60" class="rounded" /></td>
                                            <td>{{ $od->sanpham->Ten }}</td>
                                            <td>{{ $od->SoLuongMua }}</td>
                                            <td>{{ $od->bienthe->mausac->TenMau ?? 'Không rõ' }}</td>
                                            <td>{{ $od->bienthe->dungluong->DungLuong ?? 'Không rõ' }}</td>
                                            <td>{{ number_format($od->TongTien * $od->SoLuongMua, 0, ',', '.') }} đ</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Tổng cộng:</strong></td>
                                            <td>{{ number_format($total, 0, ',', '.') }} đ</td>
                                        </tr>
                                        @if($discount)
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Giảm giá:</strong></td>
                                            <td>- {{ number_format($discount_order, 0, ',', '.') }} đ</td>
                                        </tr>
                                        @endif
                                        <tr>
                                            <td colspan="5" class="text-end"><strong>Phí giao hàng:</strong></td>
                                            <td>{{ number_format($shipcost, 0, ',', '.') }} đ</td>
                                        </tr>
                                        <tr>
                                            <td colspan="5" class="text-end fw-bold text-primary"><strong>Tổng thanh toán:</strong></td>
                                            <td class="fw-bold text-primary">{{ number_format($order->TongSoTien, 0, ',', '.') }} đ</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Chi tiết giao hàng và thanh toán -->
                    <div class="col-md-4">
                        <div class="card shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Thông tin đơn hàng</h5>
                            </div>
                            <div class="card-body">
                                <h6 class="text-uppercase fw-bold">Chi tiết đặt hàng</h6>
                                <ul class="list-unstyled mb-3">
                                    <li><strong>Mã đơn hàng:</strong> {{ $order->id }}</li>
                                    <li><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</li>
                                    <li><strong>Mã giảm giá:</strong> 
                                        @if($discount)
                                            {{ $discount->Ma }}( {{ $phantram }}% )
                                        @else
                                            Không áp dụng
                                        @endif
                                    </li>
                                    <li><strong>Tổng thanh toán:</strong> {{ number_format($order->TongSoTien, 0, ',', '.') }} đ</li>
                                </ul>

                                <h6 class="text-uppercase fw-bold">Giao hàng</h6>
                                <ul class="list-unstyled mb-3">
                                    <li><strong>Tên:</strong> {{ $order->TenNguoiMua }}</li>
                                    <li><strong>SĐT:</strong> {{ $order->SoDienThoai }}</li>
                                    <li><strong>Địa chỉ:</strong> {{ $order->DiaChi }}</li>
                                </ul>

                                <h6 class="text-uppercase fw-bold">Thanh toán & Vận chuyển</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Vận chuyển:</strong> {{ $ship->Ten }}</li>
                                    <li><strong>Thanh toán:</strong> {{ $pay->Ten }}</li>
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

