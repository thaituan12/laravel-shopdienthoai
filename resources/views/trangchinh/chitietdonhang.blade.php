@extends('trangchu')
@section('orderdetail')

<section class="breadcrumb-section section-b-space" style="padding-top:20px;padding-bottom:20px;">
    <ul class="circles">
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
        <li></li>
    </ul>
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h3>Chi Tiết Đơn Hàng</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('user.order')}}">Chi Tiết Đơn Hàng</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<section class="section-b-space cart-section order-details-table">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-8">
                <div class="col-sm-12 table-responsive">
                    <table class="table cart-table table-borderless">
                        <tbody>
                            @foreach($orderdetail as $od)
                            <tr class="table-order">
                                <td>
                                    <a href="javascript:void(0)">
                                        <img src="{{ asset('/' . $od->sanpham->firstImage->TenAnh) }}" class="img-fluid blur-up lazyload" alt="">
                                    </a>
                                </td>
                                <td>
                                    <p>Tên sản phẩm</p>
                                    <h5>{{$od->sanpham->Ten}}</h5>
                                </td>
                                <td>
                                    <p>Màu</p>
                                    <h5>{{ $od->bienthe->mausac->TenMau ?? 'Không rõ' }}</h5>
                                </td>
                                <td>
                                    <p>Phiên bản</p>
                                    <h5>{{ $od->bienthe->dungluong->DungLuong ?? 'Không rõ' }}</h5>
                                </td>
                                <td>
                                    <p>Số lượng</p>
                                    <h5>{{$od->SoLuongMua}}</h5>
                                </td>
                                <td>
                                    <p>Giá</p>
                                    <h5>{{ number_format($od->TongTien*$od->SoLuongMua, 0, ',', '.') }} đ</h5>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                        <tfoot>
                            <tr class="table-order">
                                <td colspan="5">
                                    <h5 class="font-light">Tổng cộng :</h5>
                                </td>
                                <td>
                                    <h4>{{ number_format($total, 0, ',', '.') }} đ</h4>
                                </td>
                            </tr>
                            @if($discount)
                            <tr class="table-order">
                                <td colspan="5">
                                    <h5 class="font-light">Giảm giá :</h5>
                                </td>
                                <td>
                                    <h4>{{ number_format($discount_order, 0, ',', '.') }} đ</h4>
                                </td>
                            </tr>
                            @endif
                            <tr class="table-order">
                                <td colspan="5">
                                    <h5 class="font-light">Phí giao hàng :</h5>
                                </td>
                                <td>
                                    <h4>{{ number_format($shipcost, 0, ',', '.') }} đ</h4>
                                </td>
                            </tr>
                            <tr class="table-order">
                                <td colspan="5">
                                    <h4 class="theme-color fw-bold">Tổng Thanh Toán:</h4>
                                </td>
                                <td>
                                    <h4 class="theme-color fw-bold">{{ number_format($order->TongSoTien, 0, ',', '.') }} đ</h4>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="col-md-4">
                <div class="order-success">
                    <div class="row g-4">

                        <!-- Chi tiết đặt hàng -->
                        <div class="col-12 mb-3">
                            <h4>Chi tiết đặt hàng</h4>
                            <ul class="order-details">
                                <li>Mã đơn hàng: {{$order->id}}</li>
                                <li>Ngày đặt: {{$order->created_at->format('d/m/Y H:i')}}</li>
                                <li>
                                    Mã giảm giá: 
                                    @if($discount)
                                        {{ $discount->Ma }} 
                                        ( {{ $phantram }}% )
                                    @else
                                        Không có
                                    @endif
                                </li>
                                <li>Tổng thanh toán: {{ number_format($order->TongSoTien, 0, ',', '.') }} đ</li>
                            </ul>
                        </div>

                        <!-- Thông tin giao hàng -->
                        <div class="col-12 mb-3">
                            <h4>Thông tin giao hàng</h4>
                            <ul class="order-details">
                                <li>Tên người đặt: {{$order->TenNguoiMua}}</li>
                                <li>Số điện thoại: {{$order->SoDienThoai}}</li>
                                <li>Địa chỉ giao: {{ $order->DiaChi }}</li>
                            </ul>
                        </div>

                        <!-- Thanh toán và vận chuyển -->
                        <div class="col-12">
                            <h4>Thanh toán và vận chuyển</h4>
                            <ul class="order-details">
                                <li>Vận chuyển: {{$ship->Ten}}</li>
                                <li>Thanh toán: {{$pay->Ten}}</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 