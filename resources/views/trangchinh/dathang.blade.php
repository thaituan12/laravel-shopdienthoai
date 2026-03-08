@extends('trangchu')
@section('checkout')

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
                <h3>Thông Tin Đơn Hàng</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('index.checkout')}}">Thông tin đơn hàng</a></li>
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
<section class="section-b-space">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <form class="needs-validation" method="POST" action="{{ route('dathang') }}">
                    @csrf
                    <div id="billingAddress" class="row g-4">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Tên</label>
                            <input type="text" class="form-control" id="HoTen" name="HoTen" value="{{$user->HoTen}}" placeholder="Họ Tên Người Nhận">
                        </div>
                        <div class="col-md-6">
                            <label for="phone" class="form-label">Số điện thoại</label>
                            <input type="text" class="form-control" id="SDT" name="SDT" value="{{$user->SDT}}" placeholder="Số Điện Thoại Người Nhận">
                        </div>
                        <div class="col-md-12">
                            <label for="address" class="form-label">Địa chỉ</label>
                            <input class="form-control" id="DiaChi" name="DiaChi" value="{{$user->DiaChi}}"></input>
                        </div>
                        
                            <!-- Tỉnh/Thành phố -->
                            {{-- <div class="col-md-4 mb-3">
                                <label for="province" class="form-label">Tỉnh / Thành phố</label>
                                <select id="province" class="form-control" name="province_code">
                                    <option value=""> Chọn Tỉnh/Thành </option>
                                </select>
                            </div>

                            <!-- Quận/Huyện -->
                           <div class="col-md-4 mb-3">
                                <label for="district" class="form-label">Quận / Huyện</label>
                                <select id="district" class="form-control" name="district_code">
                                    <option value="">Chọn Quận/Huyện</option>
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="ward" class="form-label">Phường / Xã</label>
                                <select id="ward" class="form-control" name="ward_code">
                                    <option value="">Chọn Phường/Xã</option>
                                </select>
                            </div>
                         --}}
                    </div>
                    <hr class="my-lg-5 my-4">
                  <div class="row">
                        {{-- Hình thức vận chuyển --}}
                        <div class="col-md-4">
                            <h3 class="mb-3">Hình thức vận chuyển</h3>
                            <div class="d-block my-3">
                                @foreach($shipping as $sh)
                                <div class="form-check custom-radio-box mb-2">
                                    <input class="form-check-input" type="radio" name="rdb1" value="{{ $sh->Ten }}" id="shipping_{{ $sh->id }}">
                                    <label class="form-check-label" for="shipping_{{ $sh->id }}">{{ $sh->Ten }}</label>
                                    <div class="ms-4 text-danger fw-bold">Phí Ship: {{ number_format($sh->GiaTien, 0, ',', '.') }} đ</div>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Phương thức thanh toán --}}
                        <div class="col-md-4">
                            <h3 class="mb-3">Phương thức thanh toán</h3>
                            <div class="d-block my-3">
                                @foreach($payment as $pm)
                                <div class="form-check custom-radio-box mb-2">
                                    <input class="form-check-input" type="radio" name="rdb2"
                                    value="{{ strtolower($pm->Ten) }}" id="payment_{{ $pm->id }}"
                                    {{ strtolower($pm->Ten) == 'Thanh toán VNPAY' ? 'checked' : '' }}>
                                    <label class="form-check-label" for="payment_{{ $pm->id }}">{{ $pm->Ten }}</label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Nút đặt hàng --}}
                        <div class="col-md-4 d-flex align-items-end justify-content-center">
                            <button class="btn btn-solid-default mt-4" type="submit">Đặt hàng</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="your-cart-box">
                    <ul class="list-group mb-3">
                        <li class="list-group-item d-flex lh-condensed justify-content-between">
                            <span class="fw-bold">Tổng đơn hàng (VND)</span>
                            <strong>{{ number_format($tongtien, 0, ',', '.') }} đ</strong>
                        </li>
                        @if(session()->has('magiamgia') && session()->has('phantram'))
                            <li class="list-group-item d-flex lh-condensed justify-content-between">
                                <span class="fw-bold">Giảm giá ({{ session('phantram') }}%)</span>
                                <strong>{{ number_format(session('magiamgia'), 0, ',', '.') }} đ</strong>
                            </li>
                        @endif
                        @if(session()->has('total') && session()->has('magiamgia'))
                        <li class="list-group-item d-flex lh-condensed justify-content-between">
                            <span class="fw-bold">Còn lại (VND)</span>
                           <strong>{{ number_format(session()->get('total'), 0, ',', '.') }} đ</strong>
                        </li>
                        @endif
                    </ul>
                    <div class="input-group custome-imput-group">
                    {{-- Form áp dụng mã giảm giá --}}
                    <form action="{{ route('apdung.magiamgia') }}" method="POST" class="d-flex" style="flex: 1;">
                        @csrf
                        <select name="Ma" class="form-control" style="flex: 1;">
                            <option value=""> Chọn mã giảm giá </option>
                            @foreach($magiamgias as $giamgia)
                                @if($giamgia->TrangThai == 1)
                                    <option value="{{ $giamgia->Ma }}">
                                        {{ $giamgia->Ma }} - {{ $giamgia->PhanTramGiam }}%
                                    </option>
                                @endif
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-solid-default rounded-0 ms-2">Áp dụng</button>
                    </form>

                    {{-- Form xóa mã giảm giá --}}
                    @if(session()->has('magiamgia'))
                    <form action="{{ route('xoa.magiamgia') }}" method="POST" class="ms-2">
                        @csrf
                        <button type="submit" class="btn btn-danger rounded-0">Xóa</button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cart Section End -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Tự động check vào lựa chọn đầu tiên của "Hình thức vận chuyển"
        const firstShippingOption = document.querySelector('input[name="rdb1"]');
        if (firstShippingOption) {
            firstShippingOption.checked = true;
        }

        // Tự động check vào lựa chọn đầu tiên của "Phương thức thanh toán"
        const firstPaymentOption = document.querySelector('input[name="rdb2"]');
        if (firstPaymentOption) {
            firstPaymentOption.checked = true;
        }
    });
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function () {
    const selectedProvince = "{{ session('province_code') }}";
    const selectedDistrict = "{{ session('district_code') }}";
    const selectedWard = "{{ session('ward_code') }}";

    // Load danh sách tỉnh
    $.get('https://open.oapi.vn/location/provinces?page=0&size=100', function (response) {
        if (response && response.data) {
            response.data.forEach(function (province) {
                $('#province').append(`
                    <option value="${province.id}" ${province.id == selectedProvince ? 'selected' : ''}>
                        ${province.name}
                    </option>
                `);
            });

            // Nếu đã chọn tỉnh từ trước (session) thì load huyện
            if (selectedProvince) {
                loadDistricts(selectedProvince);
            }
        }
    });

    // Khi chọn tỉnh → load huyện
    $('#province').on('change', function () {
        const provinceId = $(this).val();
        $('#district').html('<option value="">Chọn Quận/Huyện</option>');
        $('#ward').html('<option value="">Chọn Phường/Xã</option>');

        if (provinceId) {
            loadDistricts(provinceId);
        }
    });

    // Khi chọn huyện → load xã
    $('#district').on('change', function () {
        const districtId = $(this).val();
        $('#ward').html('<option value="">Chọn Phường/Xã</option>');

        if (districtId) {
            loadWards(districtId);
        }
    });

    // Load danh sách huyện theo tỉnh
    function loadDistricts(provinceId) {
        $.get(`https://open.oapi.vn/location/districts/${provinceId}?page=0&size=200`, function (response) {
            if (response && response.data) {
                response.data.forEach(function (district) {
                    $('#district').append(`
                        <option value="${district.id}" ${district.id == selectedDistrict ? 'selected' : ''}>
                            ${district.name}
                        </option>
                    `);
                });

                // Nếu đã chọn huyện trước đó thì load xã
                if (selectedDistrict) {
                    loadWards(selectedDistrict);
                }
            }
        });
    }

    // Load danh sách xã theo huyện
    function loadWards(districtId) {
        $.get(`https://open.oapi.vn/location/wards/${districtId}?page=0&size=500`, function (response) {
            if (response && response.data) {
                response.data.forEach(function (ward) {
                    $('#ward').append(`
                        <option value="${ward.id}" ${ward.id == selectedWard ? 'selected' : ''}>
                            ${ward.name}
                        </option>
                    `);
                });
            }
        });
    }
});

</script>

@endsection