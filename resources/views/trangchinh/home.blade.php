@extends('trangchu')
@section('home')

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


<div class="container">
    <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100" src="{{asset('assets/images/furniture-images/poster/1.png')}}" alt="First slide">
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="{{asset('assets/images/furniture-images/poster/2.png')}}" alt="Second slide">
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="{{asset('assets/images/furniture-images/poster/3.png')}}" alt="Third slide">
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="{{asset('assets/images/furniture-images/poster/5.png')}}" alt="Third slide">
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="sr-only">Next</span>
        </a>
    </div>
    
</div>

<section class="ratio_asos overflow-hidden">
    <div class="container p-sm-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="title-3 text-center">
                    <h2>Sản phẩm mới</h2>
                </div>
            </div>
        </div>
        <style>
            .r-price {
                display: flex;
                flex-direction: row;
                gap: 20px;
            }

            .r-price .main-price {
                width: 100%;
            }

            .r-price .rating {
                padding-left: auto;
            }

            .product-style-3.product-style-chair .product-title {
                text-align: left;
                width: 100%;
            }

            @media (max-width:600px) {

                .product-box p,
                .product-box a {
                    text-align: left;
                }

                .product-style-3.product-style-chair .main-price {
                    text-align: right !important;
                }
            }
        </style>
        <div class="container">
            <div class="row g-sm-4 g-3">
                @foreach($sanpham as $pr)
                <div class="col-xl-2 col-lg-2 col-6">
                    <div class="product-box">
                        <div class="img-wrapper" style="position: relative ; overflow: hidden;">
                           <a href="{{ route('pages.product_detail', ['id' => $pr->id]) }}">
                                <img src="{{ asset('/' . $pr->firstImage->TenAnh) }}" class="w-100" alt="{{ $pr->Ten }}" style="object-fit: cover; height: 100%;">
                            </a>
                            <div class="circle-shape"></div>
                            <span class="background-text">Furniture</span>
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
                                        <a href="javascript:void(0)" onclick="addProductToWishlist('{{$pr->id}}', '{{$pr->Ten}}', '{{$pr->Gia}}')" class="wishlist">
                                            <i data-feather="heart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="product-style-5 product-style-chair">
                            <div class="product-title d-block mb-0">
                                <div class="r-price">
                                    <div class="main-price">
                                        <ul class="rating mb-1 mt-0">
                                            @for ($i = 1; $i <= 5; $i++) <li>
                                                <i class="fas fa-star {{ $i <= round($pr->averageRating) ? 'theme-color' : '' }}"></i>
                                                </li>
                                            @endfor
                                        </ul>
                                        <i class="text-muted" style="font-size: 12px;">({{ $pr->danhgia->count() }} đánh giá)</i>
                                    </div>
                                </div>
                                <a href="{{route('pages.product_detail',['id' => $pr->id])}}">
                                    <h6 style="color:black">{{$pr->Ten}}</h6>
                                </a>
                            </div>
                        </div>
                        @if(isset($pr->bienTheDauTien))
                        <div class="theme-color"><span style="color:red;">{{ number_format($pr->bienTheDauTien->Gia, 0, ',', '.') }} đ </div>
                        @endif
                        @if($pr->canDanhGia)
                            <span class="badge bg-warning text-dark">Cần đánh giá</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


<style>
    .products-c .bg-size {
        background-position: center 0 !important;
    }
</style>
<section class="ratio_asos overflow-hidden pb-5">
    <div class="px-0 container-fluid p-sm-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="title-3 text-center">
                    <h2>Top Sản Phẩm Nổi Bật</h2>
                </div>
            </div>
            <div class="container our-product products-c">
                @foreach($sanphamnoibat as $sp)
                <div class="col-xl-2 col-lg-2 col-6">
                    <div class="product-box">
                        <div class="img-wrapper" style="position: relative; overflow: hidden;">
                            <a href="{{ route('pages.product_detail', ['id' => $sp->id]) }}">
                                <img src="{{ asset('/' . $sp->firstImage->TenAnh) }}" class="w-100" alt="{{ $sp->Ten }}" style="object-fit: cover; height: 100%;">
                            </a>
                            <div class="circle-shape"></div>
                            <span class="background-text">Hot</span>
                            <div class="cart-wrap">
                                <ul>
                                    <li>
                                        <a href="javascript:void(0)" 
                                        onclick="addProductToWishlist(
                                            '{{ $sp->id }}', 
                                            '{{ $sp->Ten }}', 
                                            '{{ $sp->Gia }}' 
                                        )" 
                                        class="wishlist">
                                            <i data-feather="heart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="product-style-5 product-style-chair">
                            <div class="product-title d-block mb-0">
                                <div class="r-price">
                                    <div class="main-price">
                                        <ul class="rating mb-1 mt-0">
                                            @for ($i = 1; $i <= 5; $i++)
                                                <i class="fas fa-star {{ $i <= round($sp->averageRating) ? 'theme-color' : 'text-muted' }}"></i>
                                            @endfor
                                        </ul>
                                        <i class="text-muted" style="font-size: 12px;">
                                            ({{ $sp->danhgia_count ?? 0 }} đánh giá)
                                        </i>
                                    </div>
                                </div>
                                <a href="{{ route('pages.product_detail', ['id' => $sp->id]) }}">
                                    <h6 style="color:black">{{ $sp->Ten }}</h6>
                                </a>
                            </div>
                        </div>
                        @if(isset($sp->bienTheDauTien))
                        <div class="theme-color"><span style="color:red;">{{ number_format($sp->bienTheDauTien->Gia, 0, ',', '.') }} đ </div>
                        @endif
                        @if ($sp->canDanhGia)
                            <div class="badge bg-warning text-dark">Cần đánh giá</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- @if(count($sanphamdaxem)>0)
<section class="ratio_asos overflow-hidden pb-5">
    <div class="px-0 container-fluid p-sm-0">
        <div class="row m-0">
            <div class="col-12 p-0">
                <div class="title-3 text-center">
                    <h2>Sản phẩm vừa xem</h2>
                </div>
            </div>
            <div class="container our-product products-c">
                @foreach($sanphamdaxem as $sp)
                <div class="col-xl-2 col-lg-2 col-6">
                    <div class="product-box">
                        <div class="img-wrapper" style="position: relative; overflow: hidden;">
                            <a href="{{route('pages.product_detail',['id' => $sp->id])}}">
                                <img src="{{ asset('/' . $sp->firstImage->TenAnh) }}" class="w-100" alt="{{ $sp->Ten }}" style="object-fit: cover; height: 100%;">
                            </a>
                            <div class="circle-shape"></div>
                            <span class="background-text">Furniture</span>
                            <div class="cart-wrap">
                                <ul>
                                    <li>
                                        <a href="javascript:void(0)" onclick="document.getElementById('addToCartForm-{{ $spvx->id }}').submit()" class="addtocart-btn">
                                            <i data-feather="shopping-cart"></i>
                                        </a>
                                        <form id="addToCartForm-{{ $spvx->id }}" action="{{ route('them.giohang.trangchu', $spvx->id) }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </li>
                                    <li>
                                        <a href="{{route('pages.product_detail',['id' => $spvx->id])}}">
                                            <i data-feather="eye"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0)" 
                                        onclick="addProductToWishlist(
                                            '{{ $sp->id }}', 
                                            '{{ $sp->Ten }}', 
                                            '{{ $sp->Gia }}', 
                                            
                                        )" 
                                        class="wishlist">
                                            <i data-feather="heart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="product-style-5 product-style-chair">
                            <div class="product-title d-block mb-0">
                                <div class="r-price">
                                    <div class="main-price">
                                        <ul class="rating mb-1 mt-0">
                                            @for ($i = 1; $i <= 5; $i++) <li>
                                                <i class="fas fa-star {{ $i <= round($sp->averageRating) ? 'theme-color' : '' }}"></i>
                                                </li>
                                            @endfor
                                        </ul>
                                        <i class="text-muted" style="font-size: 12px;">({{ $sp->danhgia->count() }} đánh giá)</i>
                                    </div>
                                </div>
                                <a href="{{route('pages.product_detail',['id' => $sp->id])}}">
                                    <h6 style="color:black">{{$sp->Ten}}</h6>
                                </a>
                            </div>
                        </div>
                        @if(isset($sp->bienTheDauTien))
                        <div class="theme-color"><span style="color:red;">{{ number_format($sp->bienTheDauTien->Gia, 0, ',', '.') }} đ </div>
                        @endif
                        @if ($sp->canDanhGia)
                            <div class="badge bg-warning text-dark">Cần đánh giá</div>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif --}}

<div class="container">
    <section class="category-section ratio_40">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12">
                    <div class="title title-2 text-center">
                        <h2>Thương Hiệu</h2>
                    </div>
                </div>
            </div>
            <div class="row gy-3 justify-content-center">
                <div class="col-auto d-flex">
                     @foreach($thuonghieu as $br)
                    <div class="mx-2 text-center mb-4">
                        <a href="{{$br->Website}}" class="d-block p-3 bg-light rounded shadow-sm">
                            <img src="{{ asset('/' . $br->Logo) }}" class="img-fluid mx-auto d-block" alt="category image" style="max-height: 100px;">
                            <div class="category-content mt-2">
                                <h5 class="theme-color">{{ $br->Ten }}</h5>
                             </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>    
        </div>
    </section>
</div>

<div class="tap-to-top">
    <a href="#home">
        <i class="fas fa-chevron-up"></i>
    </a>
</div>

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
<script type="text/javascript">
    $(document).ready(function() {
        $('.brand-carousel').slick({
            slidesToShow: 5,
            slidesToScroll: 1,
            autoplay: true,
            autoplaySpeed: 2000,
            dots: true,
            arrows: true,
            responsive: [{
                    breakpoint: 1024,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        infinite: true,
                        dots: true
                    }
                },
                {
                    breakpoint: 600,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1
                    }
                },
                {
                    breakpoint: 480,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1
                    }
                }
            ]
        });
    });
</script>
@endsection
