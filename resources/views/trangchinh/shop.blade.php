@extends('trangchu')
@section('shop')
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
        title: 'Lỗi !',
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

<style>
    .category-list {
        list-style: none;
        padding-left: 0;
    }

    .category-list>li {
        margin-bottom: 10px;
        /* Adjust the margin as needed */
    }

    .subcategory-list {
        list-style: none;
        padding-left: 20px;
        /* Adjust the padding as needed to create indentation */
    }

    .subcategory-list>li {
        margin-bottom: 10px;
        /* Adjust the margin as needed */
    }


    #searchResults {
        max-height: 300px;
        overflow-y: auto;
        border: 1px solid #ccc;
        border-radius: 5px;
        background-color: white;
        z-index: 1000;
    }

    .list-group-item {
        padding: 10px;
        cursor: pointer;
    }

    .list-group-item:hover {
        background-color: #f0f0f0;
    }
</style>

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
                <h3>Cửa Hàng</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('pages.shop')}}">Cửa Hàng</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    
</section>

<section class="section-b-space">
    <div class="container">
        <form id="searchForm" method="GET" action="{{ route('pages.shop') }}" class="d-flex align-items-center mb-3" autocomplete="off">
            <input type="text" id="searchInput" name="search" class="form-control me-2" placeholder="Tìm kiếm sản phẩm" aria-label="Search">
            <button type="submit" style="background-color: #ff6600; border-color: #ff6600; color: white;" class="btn btn-primary">Tìm</button>
        </form>

        <div id="searchResults" class="list-group position-absolute" style="width: 100%;"></div>

         <div class="row">
            <div class="col-lg-3 category-side col-md-4">
                <div class="category-option">
                    <div class="button-close mb-3">
                        <button class="btn p-0"><i data-feather="arrow-left"></i> Close</button>
                    </div>
                    <div class="accordion category-name" id="accordionExample">
                        <div class="accordion-item category-rating">
                            <h2 class="accordion-header" id="headingTwo">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    Thương Hiệu
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                <div class="accordion-body category-scroll">
                                    <ul class="category-list">
                                        @foreach($thuonghieu as $br)
                                        <li>
                                            <div class="form-check ps-0 custome-form-check">
                                                <input class="checkbox_animated check-it" id="br1" name="thuonghieu" @if (in_array($br->id,explode(',',$q_brands))) checked="checked" @endif value="{{$br->id}}" type="checkbox" onchange="filterProductByBrand(this)" >
                                                <label class="form-check-label">{{$br->Ten}}</label>
                                                {{-- <p class=" font-light">({{$br->sanpham()->count()}})</p> --}}
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!-- In your Blade template -->
                        <div class="accordion-item category-rating">
                            <h2 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix">
                                    Danh Mục
                                </button>
                            </h2>
                            <div id="collapseSix" class="accordion-collapse collapse show" aria-labelledby="headingOne">
                                <div class="accordion-body category-scroll">
                                    <ul class="category-list">
                                        @foreach($danhmuc as $c)
                                        <li>
                                            <div class="form-check ps-0 custome-form-check">
                                                <input class="checkbox_animated check-it" id="ct1" name="danhmuc" @if($c->sanpham()->count()>0) type="checkbox" @endif @if($c->sanpham()->count()==0) type="hidden" @endif @if (in_array($c->id,explode(',',$q_categories))) checked="checked" @endif value="{{$c->id}}" onchange="filterProductByCategory(this)">
                                                <label class="form-check-label">{{$c->Ten}}</label>
                                                {{-- @if($c->sanpham()->count()>0)
                                                <p class="font-light">({{$c->sanpham()->count()}})</p>
                                                @endif --}}
                                            </div>
                                        </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="category-product col-lg-9 col-12 ratio_30">
                <div class="row g-4">
                    <!-- label and featured section -->
                    <div class="col-md-12">
                    </div>

                    <div class="col-12">
                        <div class="filter-options">
                            <div class="select-options">
                                <div class="page-view-filter">
                                    <div class="dropdown select-featured">
                                        <select class="form-select" name="orderby" id="orderby">
                                            <option value="-1" {{ $order == -1 || !isset($order) ? 'selected' : '' }}>Mặc định</option>
                                            <option value="1" {{ $order==1 ? 'selected':'' }}>Mới nhất</option>
                                            <option value="3" {{ $order==3 ? 'selected':'' }}>Giá giảm dần</option>
                                            <option value="4" {{ $order==4 ? 'selected':'' }}>Giá tăng dần</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- label and featured section -->

                <!-- Prodcut setion -->
                <div class="row g-sm-4 g-3 row-cols-lg-4 row-cols-md-3 row-cols-2 mt-1 custom-gy-5 product-style-2 ratio_asos product-list-section">
                    @foreach($sanpham as $pr)
                    @php
                        $bienTheDauTien = $pr->bienthesanpham->first();
                    @endphp
                    <div>
                        <div class="product-box">
                            <div class="img-wrapper">
                                <div class="back">
                                    <a href="{{ route('pages.product_detail', ['id' => $pr->id]) }}">
                                        <img src="{{ asset('/' . $pr->firstImage->TenAnh) }}" class="w-100" alt="{{ $pr->Ten }}" style="object-fit: cover; height: 100%;">
                                    </a>
                                </div>
                                <div class="cart-wrap">
                                    <ul>
                                        {{-- <li>
                                            <a href="javascript:void(0)" onclick="document.getElementById('addToCartForm-{{ $pr->id }}').submit()" class="addtocart-btn">
                                                <i data-feather="shopping-cart"></i>
                                            </a>
                                            <form id="addToCartForm-{{ $pr->id }}" action="{{ route('them.giohang.trangchu', $pr->id) }}" method="POST" style="display: none;">
                                                @csrf
                                            </form>
                                        </li>
                                        <li>
                                            <a href="{{route('pages.product_detail',['id' => $pr->id])}}">
                                                <i data-feather="eye"></i>
                                            </a>
                                        </li> --}}
                                        <li>
                                            <a href="javascript:void(0)" onclick="addProductToWishlist('{{$pr->id}}', '{{$pr->Ten}}', '{{$pr->Gia}}')" class="wishlist"">
                                                <i data-feather="heart"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="product-details">
                                <div class="main-price">
                                    <ul class="rating mb-1 mt-0">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star {{ $i <= round($pr->averageRating) ? 'theme-color' : 'text-muted' }}"></i>
                                        @endfor
                                    </ul>
                                    <i class="text-muted" style="font-size: 12px;">({{ $pr->danhgia->count() }} đánh giá)</i>
                                </div>
                                <div class="main-price">
                                    <a href="{{route('pages.product_detail',['id' => $pr->id])}}">
                                        <h6 style="color:black">{{$pr->Ten}}</h6>
                                    </a>
                                    <div class="listing-content">
                                        <span class="font-light">{{$pr->danhmuc->Ten}}</span>
                                    </div>
                                    @if($bienTheDauTien)
                                        <div class="theme-color"><span style="color:red;">{{ number_format($bienTheDauTien->Gia, 0, ',', '.') }} đ</span></div>
                                    @endif
                                    @if($pr->canDanhGia)
                                        <a href="{{ route('pages.product_detail', ['id' => $pr->id]) }}">
                                            <span class="badge bg-warning text-dark" style="cursor: pointer;">Cần đánh giá</span>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                {{$sanpham->links("pagination.default")}}
            </div>
        </div>
    </div>
</section>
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

<form id="frmFliter" method="GET">
    <input type="hidden" name="order" id="order" value="{{$order}}" />
    <input type="hidden" name="thuonghieu" id="thuonghieu" value="{{$q_brands}}" />
    <input type="hidden" name="danhmuc" id="danhmuc" value="{{$q_categories}}" />
    <input type="hidden" name="prange" id="prange" value="" />

</form>
@endsection

@push('scripts')
<script>
    $("#orderby").on("change", function() {
        $("#order").val($("#orderby option:selected").val());
        $("#frmFliter").submit();
    });

    function filterProductByBrand(thuonghieu) {
        var thuonghieu = "";
        $("input[name='thuonghieu']:checked").each(function() {
            if (thuonghieu == "") {
                thuonghieu += this.value;
            } else {
                thuonghieu += "," + this.value;
            }
        });
        $("#brands").val(brands);
        $("#frmFliter").submit();

    }

    function filterProductByCategory(danhmuc) {
        var danhmuc = "";
        $("input[name='danhmuc']:checked").each(function() {
            if (danhmuc == "") {
                danhmuc += this.value;
            } else {
                danhmuc += "," + this.value;
            }
        });
        $("#categories").val(danhmuc);
        $("#frmFliter").submit();

    }

    function filterProductByBrand(element) {
        let selectedBrands = Array.from(document.querySelectorAll('input[name="thuonghieu"]:checked')).map(checkbox => checkbox.value);
        let url = new URL(window.location.href);
        url.searchParams.set('thuonghieu', selectedBrands.join(','));
        url.searchParams.set('page', 1);
        window.location.href = url.href;
        
    }

    function filterProductByCategory(element) {
        let selectedCategories = Array.from(document.querySelectorAll('input[name="danhmuc"]:checked')).map(checkbox => checkbox.value);
        let url = new URL(window.location.href);
        url.searchParams.set('danhmuc', selectedCategories.join(','));
        url.searchParams.set('page', 1);
        window.location.href = url.href;
    }

    document.getElementById('orderby').addEventListener('change', function() {
        let url = new URL(window.location.href);
        url.searchParams.set('order', this.value);
        window.location.href = url.href;
    });

    document.getElementById('searchInput').addEventListener('input', handleSearchInput);
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#searchInput').on('keyup', function(event) {
            event.preventDefault();

            let query = $(this).val();

            if (query.length > 0) {
                $.ajax({
                    url: "{{ route('search') }}",
                    type: "GET",
                    data: {
                        query: query
                    },
                    success: function(data) {
                        $('#searchResults').empty();
                        if (data != null) {
                            if (data.length > 0) {
                                data.forEach(sanpham => {
                                    $('#searchResults').append(`
                                    <a href="/trangchu/chitietsanpham/${sanpham.id}" class="list-group-item list-group-item-action d-flex align-items-center" style="display: flex; align-items: center; max-width: 500px; width: 100%; overflow: hidden;">
                                        <img src="${sanpham.hinhanh}" alt="${sanpham.Ten}" class="img-thumbnail" style="width: 50px; height: 50px; object-fit: cover; margin-right: 10px;">
                                        <div style="flex: 1; max-width: calc(100% - 70px); overflow: hidden;">
                                            <span style="color: black; font-weight: bold; display: block; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${sanpham.Ten}</span>
                                            <!-- Bỏ giá khỏi hiển thị -->
                                        </div>
                                    </a>
                                `);
                                });
                            } else {
                                $('#searchResults').html('<div class="list-group-item">Không tìm thấy</div>');
                            }
                        } else {
                            $('#searchResults').html('<div class="list-group-item">Không tìm thấy</div>');
                        }
                    }
                });
            } else {
                $('#searchResults').empty();
            }
        });
    });
</script>
@endpush