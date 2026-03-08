@extends('dashboard')
@section('taophieunhap')
<div class="container mt-4">
    <h4>Tạo Phiếu Nhập Mới</h4>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('tao.phieunhap') }}" method="POST">
        @csrf

        <!-- Nhà cung cấp -->
        <div class="form-group">
            <label>Nhà cung cấp</label>
            <select name="id_NhaCungCap" class="form-control" required>
                @foreach($nhacungcap as $ncc)
                    <option value="{{ $ncc->id }}">{{ $ncc->Ten }}</option>
                @endforeach
            </select>
        </div>

        <!-- Ghi chú -->
        <div class="form-group">
            <label>Ghi chú</label>
            <textarea name="GhiChu" class="form-control" rows="2" placeholder="Ghi chú thêm (nếu có)"></textarea>
        </div>

        <!-- Ngày nhập -->
        <div class="form-group">
            <label>Thời gian nhập</label>
            <input type="datetime-local" name="ThoiGianNhap" class="form-control" value="{{ now()->format('Y-m-d\TH:i') }}" required>
        </div>

        <div class="table-wrapper" style="overflow-x: auto;">
        <!-- Danh sách biến thể -->
            <table class="table table-bordered mt-3 fixed-table" style="table-layout: fixed;">
                <thead>
                    <tr>
                        <th style="width: 20%;">Tìm kiếm</th>
                        <th style="width: 35%;">Biến thể</th>
                        <th style="width: 15%;">Số lượng nhập</th>
                        <th style="width: 20%;">Đơn giá nhập (VNĐ)</th>
                        <th style="width: 10%;"></th>
                    </tr>
                </thead>
                <tbody id="bienTheContainer">
                    <tr class="bienthe-row">
                        <td>
                            <input type="text" class="form-control timkiem-bienthe" placeholder="Nhập tên sản phẩm hoặc màu...">
                        </td>
                        <td>
                            <select name="id_BienThe[]" class="form-control select-bienthe">
                                @foreach($bienthe as $bt)
                                    <option value="{{ $bt->id }}">
                                        {{ $bt->sanpham->Ten }} - {{ $bt->mausac->TenMau }} - {{ $bt->dungluong->DungLuong }}
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            <input type="number" name="SoLuongNhap[]" class="form-control" min="1"  placeholder="Số lượng">
                        </td>
                        <td>
                            <input type="number" name="DonGiaNhap[]" class="form-control" min="0" placeholder="Đơn giá nhập">
                        </td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm remove-row">Xóa</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="d-flex align-items-center mb-3" style="gap: 1.5rem;">
            <button type="button" class="btn btn-secondary" id="themDong">Thêm dòng</button>
            <button type="submit" class="btn btn-success">Lưu phiếu nhập</button>
        </div>
    </form>
</div>

<!-- JS xử lý thêm dòng -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    
    // Thêm dòng mới
    $('#themDong').click(function () {
        const row = $('#bienTheContainer .bienthe-row').first().clone();
        row.find('input').val('');
        row.find('select').val('');
        $('#bienTheContainer').append(row);
    });

    // Xóa dòng
    $(document).on('click', '.remove-row', function () {
        const rowCount = $('#bienTheContainer .bienthe-row').length;
        if (rowCount > 1) {
            $(this).closest('tr').remove();
        }
    });

    // Tìm kiếm biến thể
    $(document).on('input', '.timkiem-bienthe', function () {
        const keyword = $(this).val().toLowerCase();
        const select = $(this).closest('tr').find('.select-bienthe');

        select.find('option').each(function () {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.includes(keyword));
        });

        select.val(''); // Reset lựa chọn
    });
</script>
<script>
$(document).on('keyup', '.timkiem-bienthe', function () {
    const $input = $(this);
    const keyword = $input.val().trim();

    const $row = $input.closest('tr');
    const $select = $row.find('.select-bienthe');

    if (keyword.length === 0) {
        $select.html('<option disabled>Vui lòng nhập từ khóa tìm kiếm</option>');
        return;
    }

    $.ajax({
        url: "{{ route('timkiem.bienthe') }}", // Cần tạo route này
        method: 'GET',
        data: { query: keyword },
        success: function (res) {
            $select.empty();

            if (res.length > 0) {
                res.forEach(bt => {
                    $select.append(`
                        <option value="${bt.id}">
                            ${bt.sanpham.Ten} - ${bt.mausac.TenMau} - ${bt.dungluong.DungLuong}
                        </option>
                    `);
                });
            } else {
                $select.append('<option disabled>Không tìm thấy biến thể</option>');
            }
        }
    });
});

</script>
@endsection
