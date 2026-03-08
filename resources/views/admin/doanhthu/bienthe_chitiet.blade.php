@extends('dashboard')

@section('chitiet_bienthe')
<div class="container">
    <h4 class="mb-4">Chi tiết biến thể đã bán của sản phẩm: <strong>{{ $tenSanPham }}</strong></h4>
    @if(isset($selectedMonth) && isset($selectedYear))
        <p>Tháng {{ $selectedMonth }}/{{ $selectedYear }}</p>
    @elseif(isset($fromDate) && isset($toDate))
        <p>Từ ngày {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}</p>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Màu sắc</th>
                <th>Dung lượng</th>
                <th>Giá</th>
                <th>Số lượng bán</th>
                <th>Tổng tiền</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bientheDaBan as $bt)
                <tr>
                    <td>{{ $bt->MauSac }}</td>
                    <td>{{ $bt->DungLuong }}</td>
                    <td>{{ number_format($bt->Gia, 0, ',', '.') }} đ
                    <td>{{ $bt->TongSoLuong }}</td>
                    <td>{{ number_format($bt->TongTien, 0, ',', '.') }} đ</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Không có biến thể nào đã bán trong tháng này.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Quay lại</a>
</div>
@endsection
