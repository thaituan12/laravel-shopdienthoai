@extends('trangchu')
@section('cart')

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
                <h3>Giỏ Hàng</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('pages.cart')}}">Giỏ Hàng</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section Start -->
<section class="cart-section section-b-space">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                @if(!empty($giohang) && count($giohang) > 0)
                <table class="table cart-table">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">Hình ảnh</th>
                            <th scope="col">Tên Sản Phẩm</th>
                            <th scope="col">Màu Sắc</th>
                            <th scope="col">Phiên Bản</th>
                            <th scope="col">Giá</th>
                            <th scope="col">Số lượng</th>
                            <th scope="col">Tổng tiền</th>
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $tongTien = 0; @endphp
                        @foreach(session('giohang', []) as $idBienThe => $item)
                            @php
                                $tongTienSanPham = $item['Gia'] * $item['SoLuong'];
                                $tongTien += $tongTienSanPham;
                            @endphp
                            <tr>
                                <td>
                                    <a href="{{ route('pages.product_detail', ['id' => $item['id']]) }}">
                                        <img src="{{ asset($item['hinhanh']) }}" style="width: 80px;" alt="">
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('pages.product_detail', ['id' => $item['id']]) }}" class="font-light">
                                        {{ $item['Ten'] }}
                                    </a>
                                </td>
                                <td>{{ $item['TenMau'] ?? 'Không rõ' }}</td>
                                <td>{{ $item['DungLuong'] ?? 'Không rõ' }}</td>
                                <td>{{ number_format($item['Gia'], 0, ',', '.') }} đ</td>
                                <td>
                                    <input 
                                        type="number" 
                                        name="SoLuong" 
                                        value="{{ $item['SoLuong'] }}" 
                                        min="1" 
                                        max="{{ $item['TonKho'] ?? 100 }}" 
                                        data-id="{{ $idBienThe }}" 
                                        onchange="capNhatGioHang(this)" 
                                        class="form-control input-number">
                                </td>
                                <td>{{ number_format($tongTienSanPham, 0, ',', '.') }} đ</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="xoaSanPhamGioHang({{ $idBienThe }})">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <button type="button" class="btn btn-danger mt-3" onclick="xoaTatCaGioHang()">
                    <i class="fas fa-trash"></i> Xóa toàn bộ giỏ hàng
                </button>
            </div>
            @php
                $tongSoLuong = 0;
                foreach($giohang as $item) {
                    $tongSoLuong += $item['SoLuong'];
                }
            @endphp
            <div class="cart-checkout-section">
                <div class="row g-4 align-items-center">
                    <!-- Cột nút "Tiếp Tục Mua" -->
                    <div class="col-lg-8">
                        <div class="left-side-button">
                            <a href="{{route('pages.shop')}}" class="btn btn-solid-default btn fw-bold mb-0">
                                <i  class="fas fa-arrow-left"></i> Tiếp Tục Mua
                            </a>
                        </div>
                    </div>

                    <!-- Cột tổng giỏ hàng -->
                    <div class="col-lg-4">
                        <div class="cart-box">
                            <div class="cart-box-details">
                                <div class="total-details">
                                    <div class="top-details">
                                        <h3 style="font-weight: bold; font-size: 24px;">Tổng Giỏ Hàng</h3>
                                        <h6 style="font-weight: bold; font-size: 20px;">
                                            Tổng Sản Phẩm: 
                                            <span style="color: red;">{{ $tongSoLuong }}</span>
                                        </h6>
                                        <h6 style="font-weight: bold; font-size: 20px;">
                                            Số Tiền: 
                                            <span style="color: red;">{{ number_format($tongTien, 0, ',', '.') }} đ</span>
                                        </h6>
                                    </div>
                                    <div class="bottom-details">
                                        <a href="{{ route('index.checkout') }}" class="btn btn-danger fw-bold">Đặt Hàng</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>Chưa có sản phẩm trong giỏ hàng</h2>
                <h5 class="mt-3">Thêm sản phẩm vào giỏ hàng ngay</h5>
                <a href="{{route('pages.shop')}}" class="btn btn-warning mt-5">Mua hàng ngay</a>
            </div>
        </div>
         @endif
    </div>
</section>

@endsection
@push('scripts')

<script>
   function capNhatGioHang(input) {
    const id = input.dataset.id;
    const SoLuong = input.value;

    fetch('{{ route('capnhat.giohang') }}', {
        method: 'PUT',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ id: id, SoLuong: SoLuong })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Thành công!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload(); // hoặc location.href = '...';
            });
        } else {
            Swal.fire({
                title: 'Lỗi!',
                text: data.message,
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            title: 'Lỗi!',
            text: 'Đã xảy ra lỗi khi cập nhật.',
            icon: 'warning',
            confirmButtonText: 'OK'
        });
    });
}

function xoaSanPhamGioHang(id) {
    Swal.fire({
        title: 'Bạn chắc chắn?',
        text: "Bạn muốn xóa sản phẩm này?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route('xoa.giohang') }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id: id })
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire({
                    icon: data.success ? 'success' : 'warning',
                    title: data.success ? 'Thành công!' : 'Lỗi!',
                    text: data.message
                }).then(() => {
                    if (data.success) location.reload();
                });
            })
            .catch(error => {
                console.error('Lỗi:', error);
                Swal.fire('Lỗi!', 'Không thể xóa sản phẩm.', 'warning');
            });
        }
    });
}

function xoaTatCaGioHang() {
    Swal.fire({
        title: 'Xóa toàn bộ giỏ hàng?',
        text: "Hành động này không thể hoàn tác!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xóa tất cả',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route('xoatatca.giohang') }}', {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire({
                    icon: data.success ? 'success' : 'warning',
                    title: data.success ? 'Thành công!' : 'Lỗi!',
                    text: data.message
                }).then(() => {
                    if (data.success) location.reload();
                });
            })
            .catch(error => {
                console.error('Lỗi:', error);
                Swal.fire('Lỗi!', 'Không thể xóa giỏ hàng.', 'warning');
            });
        }
    });
}
</script>
@endpush