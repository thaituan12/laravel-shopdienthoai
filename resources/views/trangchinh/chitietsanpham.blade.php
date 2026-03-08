@extends('trangchu')
@section('product_detail')
@if(session('message_danhgia'))
<script>
    Swal.fire({
        title: 'Thành công !',
        text: '<?php echo session('message_danhgia') ?>',
        icon: 'success',
        confirmButtonText: 'Ok'
    });
</script>
@endif
@if(session('message'))
<script>
    Swal.fire({
        title: 'Thành công !',
        text: '<?php echo session('message') ?>',
        icon: 'success',
        showCancelButton: true,
        confirmButtonText: 'Ok',
        cancelButtonText: 'Xem giỏ hàng'
    }).then((result) => {
        if (result.isConfirmed) {  
        } else if (result.isDismissed) {
        window.location.href = '<?php echo route('pages.cart') ?>';
        }
    });
</script>
@endif
@if(session('error'))
<script>
    Swal.fire({
        title: 'Thất Bại !',
        text: '<?php echo session('error') ?>',
        icon: 'warning',
        showCancelButton: true,
        cancelButtonText: 'Quay về trang chủ'
    }).then((result) => {
        if (result.isDismissed) {
            window.location.href = '<?php echo route('trangchu') ?>';
        }
    });
</script>
@endif


@if ($errors->any())
<div class="alert alert-danger text-center">
    <ul class="list-unstyled">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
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
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a style="font-weight: bold;" href="{{route('pages.product_detail',['id'=>$sanpham->id])}}">CHI TIẾT SẢN PHẨM</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><a style="font-weight: bold;" href="{{route('pages.product_detail',['id'=>$sanpham->id])}}">{{$sanpham->Ten}}</a></li>
                    </ol>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section> <!-- Shop Section start -->

<section>
    <div class="container">
        <div class="row gx-4 gy-5">
            <div class="col-lg-12 col-12">
                <div class="details-items">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-lg-2">
                                    <div class="details-image-vertical black-slide rounded">
                                        @foreach($hinhanh as $i)
                                        <div>
                                            <img src="{{ asset('/' . $i->TenAnh) }}" class="img-fluid blur-up lazyload" alt="">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="col-lg-10">
                                    <div class="details-image-1 ratio_asos">
                                        @foreach($hinhanh as $i)
                                        <div>
                                            <img src="{{ asset('/' . $i->TenAnh) }}" id="zoom_01" data-zoom-image="assets/images/fashion/1.jpg" class="img-fluid w-100 image_zoom_cls-0 blur-up lazyload" alt="">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="cloth-details-size">
                                <div class="details-image-concept">
                                    <h2>{{$sanpham->Ten}}</h2>
                                </div>
                                <div id="selectSize" class="addeffect-section product-description border-product">
                                    {{-- Chọn số lượng --}}
                                    <h6 class="product-title product-title-2 d-block">Chọn Số lượng</h6>
                                    <div class="qty-box mb-3">
                                        <div class="input-group">
                                            <input type="number" name="quantity" id="quantityInput" class="form-control input-number"
                                                value="1" min="1" max="{{ $sanpham->SoLuong }}"
                                                onchange="updateQuantity()"
                                                oninput="validity.valid||(value='');">
                                        </div>
                                    </div>

                                    {{-- Chọn Dung lượng và Màu sắc hàng ngang --}}
                                    <div class="row">
                                        <div class="col-md-4">
                                        <label for="chonMau">Màu Sắc</label>
                                        <select id="chonMau" class="form-control">
                                            
                                            @foreach($bienthe->pluck('mausac')->unique('id') as $mau)
                                                <option value="{{ $mau->id }}"
                                                    {{ $bienTheMacDinh && $bienTheMacDinh->id_MauSac == $mau->id ? 'selected' : '' }}>
                                                    {{ $mau->TenMau }}
                                                </option>
                                            @endforeach
                                        </select>
                                        </div>
                                        <div class="col-md-4">
                                        <label for="chonDungLuong">Phiên Bản</label>
                                        <select id="chonDungLuong" class="form-control">
                                            @foreach($bienthe->pluck('dungluong')->unique('id') as $dl)
                                                <option value="{{ $dl->id }}"
                                                    {{ $bienTheMacDinh && $bienTheMacDinh->id_DungLuong == $dl->id ? 'selected' : '' }}>
                                                    {{ $dl->DungLuong }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    </div>
                                </div>
                                <div id="thongTinBienThe" class="row mt-3 mb-4" style="font-weight: bold; color: #333;">
                                    {{-- Nội dung sẽ được cập nhật bằng JavaScript --}}
                                </div>
                               <div class="product-buttons" style="display: flex; gap: 10px;">
                                    <form id="wishlistForm" method="POST">
                                        @csrf
                                        <input type="hidden" id="id" name="id" value="{{ $sanpham->id }}">
                                        <input type="hidden" id="Ten" name="Ten" value="{{ $sanpham->Ten }}">
                                        <input type="hidden" id="TenAnh" name="TenAnh" value="{{ $hinhanh->first()->TenAnh ?? '' }}">

                                        <button type="button" class="btn btn-solid" 
                                            onclick="addProductToWishlist(
                                                document.getElementById('id').value,
                                                document.getElementById('Ten').value,
                                                document.getElementById('TenAnh').value
                                            )">
                                            <i class="fa fa-bookmark fz-16 me-2"></i>
                                            <span>Thêm Yêu Thích</span>
                                        </button>
                                    </form>
                                    <form id="addtocartform" method="POST" action="{{ route('them.giohang') }}">
                                            @csrf

                                                <!-- Gửi id sản phẩm gốc -->
                                            <input type="hidden" name="id" value="{{ $sanpham->id }}">

                                                <!-- Gửi id biến thể (JS cập nhật khi chọn màu & dung lượng) -->
                                            <input type="hidden" name="id_BienThe" id="idBienThe" value="">

                                                <!-- Gửi số lượng -->
                                            <input type="hidden" name="SoLuong" id="giaSanPham" value="1">

                                            <button type="submit" onclick="syncQuantity()" class="btn btn-solid hover-solid btn-animation" id="cartEffect">
                                                <i class="fa fa-shopping-cart"></i>
                                                <span>Thêm Giỏ Hàng</span>
                                            </button>
                                    </form>
                                        <script>
                                            function syncQuantity() {
                                            let quantityInput = document.getElementById('quantityInput');
                                            let maxQty = parseInt(quantityInput.getAttribute('max'));
                                            let qty = parseInt(quantityInput.value);

                                            if (qty > maxQty) {
                                                alert("Số lượng sản phẩm trong kho không đủ. Tối đa là " + maxQty);
                                                quantityInput.value = maxQty;
                                                document.getElementById('giaSanPham').value = maxQty;
                                            } else {
                                                document.getElementById('giaSanPham').value = qty;
                                            }
                                        }
                                    </script>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="cloth-review">
                    <nav>
                        <div class="nav nav-tabs" id="nav-tab" role="tablist">
                            <button class="nav-link active" id="nav-home-tab" data-bs-toggle="tab" data-bs-target="#desc" type="button">Mô tả</button>

                            <button class="nav-link" id="nav-speci-tab" data-bs-toggle="tab" data-bs-target="#speci" type="button">Thông số kỹ thuật</button>

                            <button class="nav-link" id="nav-contact-tab" data-bs-toggle="tab" data-bs-target="#review" type="button">Đánh giá</button>
                        </div>
                    </nav>

                    <div class="tab-content" id="nav-tabContent">
                        <div class="tab-pane fade show active" id="desc">
                            <div class="shipping-chart">
                                <div class="part">
                                    <p class="font-light">{{$sanpham->MoTa}}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="speci">
                            <div class="pro mb-4">
                                <div class="table-responsive">
                                    <table class="table table-part">
                                        @foreach($thongso as $s)
                                        <tr>
                                            <th>{{$s->TenThongSo}}</th>
                                            <td>{{$s->MoTaThongSo}}</td>
                                        </tr>
                                        @endforeach
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="review">
                            <div class="row g-4">
                                <div class="col-lg-4">
                                    <div class="customer-rating">
                                        <h2>Đánh giá của khách hàng</h2>
                                        <ul class="rating my-2 d-inline-block">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <li>
                                                    <i class="fas fa-star {{ $i <= round($averageRating) ? 'theme-color' : '' }}"></i>
                                                </li>
                                            @endfor
                                        </ul>

                                        <div class="global-rating">
                                            <h5 class="font-light">{{ $danhgia->count() }} Đánh giá</h5>
                                        </div>

                                        <ul class="rating-progess">
                                            @if ($danhgia->count() > 0)
                                                @foreach ($ratingCounts as $star => $count)
                                                    <li>
                                                        <h5 class="me-3">{{ $star }} Sao</h5>
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ ($count / $danhgia->count()) * 100 }}%"
                                                                aria-valuenow="{{ $count }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                        </div>
                                                        <h5 class="ms-3">{{ round(($count / $danhgia->count()) * 100) }}%</h5>
                                                    </li>
                                                @endforeach
                                            @else
                                                <li><h5 class="me-3">Chưa có đánh giá</h5></li>
                                            @endif
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-lg-8">
                                    <div class="review-box">
                                        @if(Auth::check())
                                            @if($bientheChuaDanhGia->count() > 0)
                                            <p>Số lượng sản phẩm chưa đánh giá: {{ $bientheChuaDanhGia->count() }}</p>
                                                @foreach($bientheChuaDanhGia as $bt)
                                                    <form class="row g-4 border p-3 mb-4" method="POST" action="{{ route('tao.danhgia') }}">
                                                        @csrf
                                                        <input type="hidden" name="id_SanPham" value="{{ $bt->id_SanPham }}">
                                                        <input type="hidden" name="id_BienThe" value="{{ $bt->id }}">
                                                        <input type="hidden" name="id_DonHang" value="{{ $bt->id_DonHang }}">

                                                        <div class="col-12">
                                                            <p><strong>{{ $bt->TenSanPham }} - {{ $bt->mausac->TenMau }} - {{ $bt->dungluong->DungLuong }}</strong></p>
                                                            <p>Số lượng đã mua: {{ $bt->SoLuongMua }}</p>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="star-rating mb-3 d-inline-block">
                                                                @for ($i = 5; $i >= 1; $i--)
                                                                    <input id="star{{ $i }}-{{ $bt->id }}" name="SoSao" type="radio" value="{{ $i }}" class="star" />
                                                                    <label for="star{{ $i }}-{{ $bt->id }}" title="{{ $i }} stars">★</label>
                                                                @endfor
                                                            </div>
                                                        </div>

                                                        <div class="col-12">
                                                            <label for="comments-{{ $bt->id }}" class="mb-1">Bình luận</label>
                                                            <textarea class="form-control" id="comments-{{ $bt->id }}" name="BinhLuan" style="height: 100px" required placeholder="Viết đánh giá của bạn tại đây..."></textarea>
                                                        </div>

                                                        <div class="col-12">
                                                            <button type="submit" class="btn default-light-theme default-theme default-theme-2">
                                                                Gửi đánh giá
                                                            </button>
                                                        </div>
                                                    </form>
                                                @endforeach
                                            @endif
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="customer-review-box">
                                        <h4>Bình luận</h4>
                                        @foreach($danhgia as $r)
                                        <div class="customer-section">
                                            <div class="customer-details">
                                                <h5>{{ $r->user->HoTen ?? 'Người dùng không tồn tại' }}</h5>
                                                @if ($r->bienthe)
                                                    <p>
                                                        <strong>
                                                            {{ $r->bienthe->sanpham->Ten ?? 'Sản phẩm' }} -
                                                            {{ $r->bienthe->mausac->TenMau ?? '' }} -
                                                            {{ $r->bienthe->dungluong->DungLuong ?? '' }}
                                                        </strong>
                                                    </p>
                                                    @php
                                                        $soLuongMua = DB::table('chitietdonhang')
                                                            ->where('id_BienThe', $r->id_BienThe)
                                                            ->where('id_SanPham', $r->id_SanPham)
                                                            ->whereIn('id_DonHang', function($q) use ($r) {
                                                                $q->select('id')
                                                                ->from('donhang')
                                                                ->where('id_NguoiMua', $r->id_NguoiBinhLuan)
                                                                ->where('TrangThai', 6);
                                                            })
                                                            ->sum('SoLuongMua');
                                                    @endphp
                                                    <p>Số lượng đã mua: {{ $soLuongMua }}</p>
                                                @endif

                                                <ul class="rating my-2 d-inline-block">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        <li>
                                                            <i class="fas fa-star {{ $i <= $r->SoSao ? 'theme-color' : '' }}"></i>
                                                        </li>
                                                    @endfor
                                                </ul>

                                                <p class="font-light">{{ $r->BinhLuan }}</p>
                                                <p class="date-custo font-light">{{ $r->created_at->format('d/m/Y H:i') }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Shop Section end -->
<script>
    function addProductToWishlist(id, Ten, Gia, TenAnh) {
        fetch('{{ route('them.yeuthich') }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ id: id, Ten: Ten, Gia: Gia, TenAnh: TenAnh })
        })
        .then(res => res.json())
        .then(data => {
            Swal.fire({
                title: data.status === 200 ? 'Thành công!' : 'Thông báo',
                text: data.message,
                icon: data.status === 200 ? 'success' : 'info',
                showCancelButton: true,
                confirmButtonText: 'OK',
                cancelButtonText: 'Xem yêu thích'
            }).then((result) => {
                if (result.isConfirmed) {
                    location.reload();
                } else if (result.isDismissed) {
                    window.location.href = '{{ route('hienthi.wishlist') }}';
                }
            });
        })
        .catch(error => {
            Swal.fire({
                title: 'Lỗi!',
                text: 'Không thể thêm vào danh sách yêu thích.',
                icon: 'error',
                confirmButtonText: 'Đóng'
            });
            console.error('Wishlist Error:', error);
        });
    }

</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    const bienTheList = @json($bienthe); 

    const thongTinEl = document.getElementById('thongTinBienThe');

    function capNhatBienThe() {
        const idMau = document.getElementById('chonMau').value;
        const idDungLuong = document.getElementById('chonDungLuong').value;

        if (!idMau || !idDungLuong) {
            thongTinEl.innerHTML = '';
            return;
        }

        const bienThe = bienTheList.find(bt =>
            bt.id_MauSac == idMau && bt.id_DungLuong == idDungLuong
        );

        if (bienThe) {
            thongTinEl.innerHTML = `
                <div class="col-md-4">
                    <label>Số lượng còn</label>
                    <div class="form-control">${bienThe.SoLuong}</div>
                </div>
                <div class="col-md-4">
                    <label>Đã bán</label>
                    <div class="form-control">${bienThe.SoLuongDaBan}</div>
                </div>
                <div class="col-md-4">
                    <label>Giá</label>
                    <div class="form-control">${Number(bienThe.Gia).toLocaleString('vi-VN')} VNĐ</div>
                </div>
            `;

            document.getElementById('giaSanPham').value = bienThe.Gia;
            document.getElementById('idBienThe').value = bienThe.id;
            document.getElementById('quantityInput').max = bienThe.SoLuong;
            document.getElementById('quantityInput').value = 1;
        }
    }

    document.getElementById('chonMau').addEventListener('change', capNhatBienThe);
    document.getElementById('chonDungLuong').addEventListener('change', capNhatBienThe);
    window.addEventListener('DOMContentLoaded', capNhatBienThe); 
</script>


@endsection