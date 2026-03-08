@extends('dashboard')
@section('thongke')
<!-- Begin Page Content -->
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div class="ml-auto">
            {{-- <a href="{{route('admin.selectDates')}}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                <i class="fas fa-download fa-sm text-white-50"></i> Tạo báo cáo
            </a> --}}
        </div>
    </div>
    @if(isset($fromDate) && isset($toDate))
    <h2 class="text-center">Thống kê từ ngày {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}</h2>
@else
    <h2 class="text-center">Thống kê tháng {{ $selectedMonth }} năm {{ $selectedYear }}</h2>
@endif
    <form action="{{ route('admin') }}" method="GET" class="form-inline mb-4">
        <label class="mr-2">Chọn tháng:</label>
        <select name="month" class="form-control mr-2">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}" {{ isset($selectedMonth) && $selectedMonth == $m ? 'selected' : '' }}>Tháng {{ $m }}</option>
            @endfor
        </select>

        <label class="mr-2">Chọn năm:</label>
        <select name="year" class="form-control mr-2">
            @for ($y = now()->year; $y >= 2020; $y--)
                <option value="{{ $y }}" {{ isset($selectedYear) && $selectedYear == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>

        <button type="submit" class="btn btn-primary">Xem thống kê</button>
        
    </form>
    {{-- <h2 class="mb-3 text-center">
    Thống kê doanh thu từ ngày {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }}
    đến ngày {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }}
</h2> --}}
    <form action="{{ route('thongke.ngay') }}" method="GET" class="form-inline mb-4">
    <label class="mr-2">Từ ngày:</label>
    <input type="date" name="from_date" class="form-control mr-2"
        value="{{ request('from_date', $fromDate ?? '') }}">

    <label class="mr-2">Đến ngày:</label>
    <input type="date" name="to_date" class="form-control mr-2"
        value="{{ request('to_date', $toDate ?? '') }}">

    <button type="submit" class="btn btn-primary">Xem thống kê</button>
</form>
    
            <!-- Content Row -->
            <div class="row">

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Tổng doanh thu của cửa hàng</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdoanhthu, 0, ',', '.') }} đ</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Doanh thu trong thánh này</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($doanhthuthang, 0, ',', '.') }} đ</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Earnings (Monthly) Card Example -->
                <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Tổng số đơn hàng trong tháng</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($tongsodonhangtrongthang, 0, ',', '.') }} Đơn
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-left-info shadow h-100 py-2">
        <div class="card-body">
            <div class="row no-gutters align-items-center">
                <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                        Tổng sản phẩm số đã bán</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ number_format($tongsanpham, 0, ',', '.') }} Sản phẩm
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tổng đơn hàng đã hoàn thành</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdonhangdahoanthanh, 0, ',', '.') }} Đơn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tổng đơn hàng chờ xác nhận</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdonhangchoxacnhan, 0, ',', '.') }} Đơn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Tổng đơn hàng đang giao</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdonhangdanggiao, 0, ',', '.') }} Đơn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        

        <!-- Earnings (Monthly) Card Example -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Đơn hàng đã hủy
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdonhangdahuy, 0, ',', '.') }} Đơn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Đơn hàng đã hoàn trả
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($tongdonhangdahoantra, 0, ',', '.') }} Đơn</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @if(isset($fromDate) && isset($toDate))
    <h5 class="mt-4">Top 10 sản phẩm bán chạy (từ {{ \Carbon\Carbon::parse($fromDate)->format('d/m/Y') }} đến {{ \Carbon\Carbon::parse($toDate)->format('d/m/Y') }})</h5>
    @elseif(isset($selectedMonth) && isset($selectedYear))
        <h5 class="mt-4">Top 10 sản phẩm bán chạy (trong tháng {{ $selectedMonth }}/{{ $selectedYear }})</h5>
    @else
        <h5 class="mt-4">Top 10 sản phẩm bán chạy</h5>
    @endif
    <table class="table table-bordered mt-2">
        <thead>
            <tr>
                <th>Mã</th>
                <th>Tên sản phẩm</th>
                <th>Tổng số lượng bán</th>
                <th>Tổng tiền</th>
                <th>Chi tiết</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($sanPhamBanChay as $index => $sp)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sp->Ten }}</td>
                    
                    <td>{{ $sp->TongSoLuong }}</td>
                    <td>{{ number_format($sp->TongTien, 0, ',', '.') }} đ</td>
                    <td>
                        @if(isset($fromDate) && isset($toDate))
                            <a href="{{ route('admin.thongke.sanphamchitiet.ngay', ['id' => $sp->id, 'from_date' => $fromDate, 'to_date' => $toDate]) }}"
                            class="btn btn-sm btn-primary" title="Xem chi tiết biến thể đã bán">
                                Xem
                            </a>
                        @else
                            <a href="{{ route('admin.thongke.sanphamchitiet', ['id' => $sp->id, 'month' => $selectedMonth, 'year' => $selectedYear]) }}"
                            class="btn btn-sm btn-primary" title="Xem chi tiết biến thể đã bán">
                                Xem
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Không có sản phẩm nào bán trong tháng này.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
<!-- /.container-fluid -->
@endsection