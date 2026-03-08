@extends('trangchu')
@section('wishlist')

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
                <h3>Danh Sách Yêu Thích</h3>
                <nav>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{route('trangchu')}}">
                                <i class="fas fa-home"></i>
                            </a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"><a href="{{route('hienthi.wishlist')}}">Danh Sách Yêu Thích</a></li>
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
                @if(count($yeuthich) > 0)
                <table class="table cart-table">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">Hình ảnh</th>
                            <th scope="col">Tên Sản Phẩm</th>
                            
                            <th scope="col">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                         @foreach($yeuthich as $item)
                        <tr>
                            <td>
                                <a href="{{ route('pages.product_detail', ['id' => $item['id']]) }}">
                                    <img src="{{ asset($item['hinhanh']) }}" class="blur-up lazyload" style="width: 80px;" alt="">
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('pages.product_detail', ['id' => $item['id']]) }}" class="font-light">
                                    {{ $item['Ten'] }}
                                </a>
                            </td>
                            <td>
                                <button type="button" class="btn btn-danger btn-sm" onclick="xoaSanPhamYeuThich({{ $item['id'] }})">
                                        <i class="fas fa-times"></i>
                                </button>
                            </td>    
                        </tr>
                         @endforeach
                    </tbody>
                </table>
                <button type="button" class="btn btn-danger mt-3" onclick="xoaTatCaYeuThich()">
                    <i class="fas fa-trash"></i> Xóa toàn bộ danh sách yêu thích
                </button>
            </div>
        </div>
        @else
        <div class="row">
            <div class="col-md-12 text-center">
                <h2>Chưa có sản phẩm trong danh sách yêu thích</h2>
                <h5 class="mt-3">Thêm sản phẩm vào danh sách yêu thích ngay</h5>
                <a href="{{route('pages.shop')}}" class="btn btn-warning mt-5">Thêm vào ngay</a>
            </div>
        </div>
         @endif
    </div>
</section>

@endsection
@push('scripts')

<script>
function xoaSanPhamYeuThich(id) {
    Swal.fire({
        title: 'Bạn chắc chắn?',
        text: "Bạn muốn xóa sản phẩm này?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xóa',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route('xoa.wishlist') }}', {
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

function xoaTatCaYeuThich() {
    Swal.fire({
        title: 'Xóa toàn bộ giỏ hàng?',
        text: "Hành động này không thể hoàn tác!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Xóa tất cả',
        cancelButtonText: 'Hủy'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch('{{ route('xoatatca.wishlist') }}', {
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