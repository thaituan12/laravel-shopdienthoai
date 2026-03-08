@extends('trangchu')
@section('user_order')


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
                <h3>Danh Sách Đơn Hàng</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('user.order')}}">Danh Sách Đơn Hàng</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
@if(session('success'))
<div class="alert alert-success" style="text-align: center;">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger" style="text-align: center;">
    {{ session('error') }}
</div>
@endif
<!-- Cart Section Start -->
<section class="cart-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
               @if($order->count()>0)
               <table class="table cart-table">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">Mã đơn hàng</th>
                                <th scope="col">Tổng số tiền</th>
                                <th scope="col">Ngày đặt</th>
                                <th scope="col">Trạng thái</th>
                                <th scope="col">Thời gian theo dõi</th>
                                <th scope="col">Xem chi tiết đơn hàng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order as $o)
                            <tr>
                                <td>
                                <p class="mt-0">{{$o->id}}</p>
                            </td>
                            <td>
                                <p class="fs-6 m-0"> {{ number_format($o->TongSoTien, 0, ',', '.') }} đ</p>
                            </td>
                            <td>
                                <p class="mt-0">{{ $o->created_at->format('d/m/Y H:i') }}</p>
                            </td>
                            <td>
                                @if($o->TrangThai==0)
                                    <p class="danger-button btn btn-sm">Đã hủy</p>
                                @endif

                                @if($o->TrangThai==1)
                                    <p class="danger-button btn btn-sm">Chờ xác nhận</p>
                                @endif

                                @if ($o->TrangThai==2)
                                    <p class="success-button btn btn-sm">Đã từ chối</p>
                                @endif
                            
                                @if ($o->TrangThai==3)
                                    <p class="success-button btn btn-sm">Đã xác nhận</p>
                                @endif

                                @if ($o->TrangThai==4)
                                    <p class="success-button btn btn-sm">Đã thanh toán (VNPAY) </p>
                                @endif

                                @if ($o->TrangThai==5)
                                    <p class="success-button btn btn-sm">Đang giao hàng</p>
                                @endif

                                @if ($o->TrangThai==6)
                                    <p class="success-button btn btn-sm">Đã hoàn thành</p>
                                @endif

                                @if ($o->TrangThai==7)
                                    <p class="success-button btn btn-sm">Đã hoàn trả hàng</p>
                                @endif


                                </td>
                                @php
                                    $trangthaiHienTai = $o->TrangThai;
                                    $log = $o->lichsudonghang->firstWhere('trang_thai', $trangthaiHienTai);
                                @endphp

                                <td>
                                    @if($trangthaiHienTai == 1)
                                        <p class="mt-0">Chưa duyệt</p>
                                    @elseif($log)
                                        <p class="mt-0">{{ \Carbon\Carbon::parse($log->thoi_gian)->format('d/m/Y H:i') }}</p>
                                    @else
                                        <p class="mt-0">Không có dữ liệu</p>
                                    @endif
                                </td>
                            <td>
                                <a href="{{ route('order.detail', ['id' => $o->id]) }}">
                                    <button class="btn btn-primary btn-lg rounded-pill shadow-sm">
                                        Xem
                                    </button>
                                </a>
                                {{-- Nút Hủy: màu đỏ (chỉ khi trạng thái = 1) --}}
                               @if(in_array($o->TrangThai, [1]))
                                    <a href="{{ route('huy.donhang', ['id' => $o->id]) }}"
                                    onclick="return confirm('Bạn có chắc chắn muốn hủy đơn hàng này không?')">
                                        <button class="btn btn-danger btn-lg rounded-pill shadow-sm">
                                            Hủy
                                        </button>
                                    </a>
                                @endif
                            </td>
                        @endforeach
                    </tbody>
                </table>
                @else
            <div class="row">
                <div class="col-md-12 text-center">
                    <h2>Chưa có đơn hàng</h2>
                    <h5 class="mt-3">Bạn chưa đặt hàng nào. Hãy mua sắm ngay để trải nghiệm những sản phẩm tuyệt vời!</h5>
                    <a href="{{route('pages.shop')}}" class="btn btn-warning mt-5">Mua hàng ngay</a>
                </div>
            </div>
         @endif
    </div>
</section>
@endsection