<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SanphamController;
use App\Http\Controllers\DanhmucController;
use App\Http\Controllers\ThuonghieuController;
use App\Http\Controllers\NhaCungCapController;
use App\Http\Controllers\HinhthucvanchuyenController;
use App\Http\Controllers\PhuongthucthanhtoanController;
use App\Http\Controllers\MagiamgiaController;
use App\Http\Controllers\DonhangADMController;
use App\Http\Controllers\DonhangController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\GiohangController;
use App\Http\Controllers\MauSacController;
use App\Http\Controllers\DathangController;
use App\Http\Controllers\YeuthichController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\TonkhoController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\BientheController;
use App\Http\Controllers\PhienbanController;
use App\Http\Controllers\cateController;
use App\Http\Controllers\VNPayController; 
use App\Http\Controllers\ThongkeController;
use App\Http\Controllers\ThongsokythuatController;

 Route::middleware('role:admin,nhanvien')->group(function () {

    /// TRANG QUẢN TRỊ , ADMIN , NHÂN VIÊN
    Route::get('/admin/thongke/thang', [ThongkeController::class, 'thongKeTheoThang'])->name('admin');
    Route::get('/admin/thongke/ngay', [ThongkeController::class, 'thongKeTheoNgay'])->name('thongke.ngay');
    Route::get('/admin/thongke/sanphamchitiet/{id}', [ThongKeController::class, 'sanphamChiTiet'])->name('admin.thongke.sanphamchitiet');
    Route::get('/admin/thongke/sanphamchitiet-ngay/{id}', [ThongKeController::class, 'sanphamChiTietTheoNgay'])->name('admin.thongke.sanphamchitiet.ngay');

    Route::get('/admin/sanpham', [SanphamController::class, 'hienThiSanPham'])->name('listsanpham');
    Route::get('/admin/sanpham/themsanpham', [SanphamController::class, 'trangThemSanPham']);
    Route::post('/admin/sanpham/themsanpham', [SanphamController::class, 'taoSanPham'])->name('them.sanpham');
    Route::get('/admin/sanpham/suasanpham/{id}', [SanphamController::class, 'suaSanPham'])->name('sua.sanpham');
    Route::put('/admin/sanpham/capnhatsanpham/{id}', [SanphamController::class, 'capNhatSanPham'])->name('capnhat.sanpham');
    Route::post('/admin/sanpham/capnhattrangthai/{id}', [SanphamController::class, 'capNhatTrangThai'])->name('capnhattrangthai.sanpham');
    Route::delete('/admin/sanpham/xoa/{id}', [SanphamController::class, 'xoaSanPham'])->name('xoa.sanpham');

    Route::get('/admin/sanpham/thongsokythuat/{id}', [ThongsokythuatController::class, 'hienThiThongSoKyThuatSanPham'])->name('sanpham.thongso');
    Route::get('/admin/sanpham/thongsokythuat/{id}/themthongso', [ThongsokythuatController::class, 'trangThemThongSo'])->name('them.thongso');
    Route::post('/admin/sanpham/thongsokythuat/taothongso', [ThongsokythuatController::class, 'themThongSo'])->name('tao.thongso');
    Route::get('/admin/sanpham/thongsokythuat/{id}/suathongso', [ThongsokythuatController::class, 'trangSuaThongSo'])->name('sua.thongso');
    Route::post('/admin/sanpham/thongsokythuat/{id}/capnhatthongso', [ThongsokythuatController::class, 'capNhatThongSo'])->name('capnhat.thongso');
    Route::delete('/admin/sanpham/thongsokythuat/{id}/xoathongso', [ThongsokythuatController::class, 'xoaThongSo'])->name('xoa.thongso');

    Route::get('/admin/sanpham/bienthesanpham/{id}', [BientheController::class, 'hienThiBienTheSanPham'])->name('sanpham.bienthe');
    Route::get('/admin/sanpham/bienthesanpham/{id}/thembienthe', [BientheController::class, 'trangThemBienThe'])->name('them.bienthe');
    Route::post('/admin/sanpham/bienthesanpham/taobienthe', [BientheController::class, 'themBienThe'])->name('tao.bienthe');
    Route::get('/admin/sanpham/bienthesanpham/{id}/suabienthe', [BientheController::class, 'trangSuaBienThe'])->name('sua.bienthe');
    Route::post('/admin/sanpham/bienthesanpham/{id}/capnhatbienthe', [BientheController::class, 'capNhatBienThe'])->name('capnhat.bienthe');
    Route::delete('/admin/sanpham/bienthesanpham/{id}/xoatbienthe', [BientheController::class, 'xoaBienThe'])->name('xoa.bienthe');

    Route::get('/admin/sanpham/hinhanh/{id}', [SanphamController::class, 'hienThiAnhSanPham'])->name('listanh');
    Route::get('/admin/sanpham/hinhanh/{id}/themhinhanh', [SanphamController::class, 'trangThemAnh'])->name('them.hinhanh');
    Route::post('/admin/sanpham/hinhanh/taohinhanh', [SanphamController::class, 'taoAnh'])->name('tao.hinhanh');
    Route::get('/admin/sanpham/hinhanh/{id}/suahinhanh', [SanphamController::class, 'trangSuaAnh'])->name('sua.hinhanh');
    Route::post('/admin/sanpham/hinhanh/{id}/capnhathinhanh', [SanphamController::class, 'capNhatAnh'])->name('capnhat.hinhanh');
    Route::delete('/admin/sanpham/hinhanh/{id}/xoahinhanh', [SanphamController::class, 'xoaAnh'])->name('xoa.hinhanh');
    
    Route::get('/admin/danhmuc', [DanhMucController::class, 'hienThiDanhMuc'])->name('listdanhmuc');
    Route::get('/admin/danhmuc/themdanhmuc', [DanhmucController::class, 'trangThemDanhMuc']);
    Route::post('/admin/danhmuc/themdanhmuc', [DanhmucController::class, 'taoDanhMuc'])->name('them.danhmuc');
    Route::get('/admin/danhmuc/suadanhmuc/{id}', [DanhmucController::class, 'suaDanhMuc'])->name('sua.danhmuc');
    Route::put('/admin/danhmuc/capnhatdanhmuc/{id}', [DanhmucController::class, 'capNhatDanhMuc'])->name('capnhat.danhmuc');
    Route::delete('/admin/danhmuc/xoa/{id}', [DanhmucController::class, 'xoaDanhMuc'])->name('xoa.danhmuc');
    Route::post('/admin/danhmuc/{id}/trangthai', [DanhMucController::class, 'capNhatTrangThaiDanhMuc'])->name('capnhattrangthai.danhmuc');

    Route::get('/admin/thuonghieu', [ThuongHieuController::class, 'hienThiThuongHieu'])->name('listthuonghieu');
    Route::get('/admin/thuonghieu/themthuonghieu', [ThuongHieuController::class, 'trangThemThuongHieu']);
    Route::post('/admin/thuonghieu/themthuonghieu', [ThuongHieuController::class, 'taoThuongHieu'])->name('them.thuonghieu');
    Route::get('/admin/thuonghieu/suathuonghieu/{id}', [ThuongHieuController::class, 'suaThuongHieu'])->name('sua.thuonghieu');
    Route::put('/admin/thuonghieu/capnhatthuonghieu/{id}', [ThuongHieuController::class, 'capNhatThuongHieu'])->name('capnhat.thuonghieu');
    Route::delete('/admin/thuonghieu/xoa/{id}', [ThuongHieuController::class, 'xoaThuongHieu'])->name('xoa.thuonghieu');

    Route::get('/admin/nhacungcap', [NhaCungCapController::class, 'hienThiNhaCungCap'])->name('listnhacungcap');
    Route::get('/admin/nhacungcap/themnhacungcap', [NhaCungCapController::class, 'trangThemNhaCungCap']);
    Route::post('/admin/nhacungcap/themnhacungcap', [NhaCungCapController::class, 'taoNhaCungCap'])->name('them.nhacungcap');
    Route::get('/admin/nhacungcap/suanhacungcap/{id}', [NhaCungCapController::class, 'suaNhaCungCap'])->name('sua.nhacungcap');
    Route::put('/admin/nhacungcap/capnhatnhacungcap/{id}', [NhaCungCapController::class, 'capNhatNhaCungCap'])->name('capnhat.nhacungcap');
    Route::delete('/admin/nhacungcap/xoa/{id}', [NhaCungCapController::class, 'xoaNhaCungCap'])->name('xoa.nhacungcap');

    Route::get('/admin/htvc', [HinhthucvanchuyenController::class, 'hienThiHTVC'])->name('listhtvc');
    Route::get('/admin/htvc/themhtvc', [HinhthucvanchuyenController::class, 'trangThemHTVC']);
    Route::post('/admin/htvc/themhtvc', [HinhthucvanchuyenController::class, 'taoHTVC'])->name('them.htvc');
    Route::get('/admin/htvc/suahtvc/{id}', [HinhthucvanchuyenController::class, 'suaHTVC'])->name('sua.htvc');
    Route::put('/admin/htvc/capnhathtvc/{id}', [HinhthucvanchuyenController::class, 'capNhatHTVC'])->name('capnhat.htvc');
    Route::delete('/admin/htvc/xoahtvc/{id}', [HinhthucvanchuyenController::class, 'xoaHTVC'])->name('xoa.htvc');

    Route::get('/admin/mausac', [MauSacController::class, 'hienThiMau'])->name('listmau');
    Route::get('/admin/mausac/themmau', [MauSacController::class, 'trangThemMau']);
    Route::post('/admin/mausac/themmau', [MauSacController::class, 'themMau'])->name('them.mau');
    Route::get('/admin/mausac/suamau/{id}', [MauSacController::class, 'trangSuaMau'])->name('sua.mau');
    Route::put('/admin/mausac/capnhatmau/{id}', [MauSacController::class, 'capNhatMau'])->name('capnhat.mau');
    Route::delete('/admin/mausac/xoamau/{id}', [MauSacController::class, 'xoaMau'])->name('xoa.mau');

    Route::get('/admin/phienban', [PhienbanController::class, 'hienThiPhienBan'])->name('listphienban');
    Route::get('/admin/phienban/themphienban', [PhienbanController::class, 'trangThemPhienBan']);
    Route::post('/admin/phienban/themphienban', [PhienbanController::class, 'themPhienBan'])->name('them.phienban');
    Route::get('/admin/phienban/suaphienban/{id}', [PhienbanController::class, 'trangSuaPhienBan'])->name('sua.phienban');
    Route::put('/admin/phienban/capnhatphienban/{id}', [PhienbanController::class, 'capNhatPhienBan'])->name('capnhat.phienban');
    Route::delete('/admin/phienban/xoaphienban/{id}', [PhienbanController::class, 'xoaPhienBan'])->name('xoa.phienban');

    Route::get('/admin/pttt', [PhuongthucthanhtoanController::class, 'hienThiPTTT'])->name('listpttt');
    Route::get('/admin/pttt/thempttt', [PhuongthucthanhtoanController::class, 'trangThemPTTT']);
    Route::post('/admin/pttt/thempttt', [PhuongthucthanhtoanController::class, 'taoPTTT'])->name('them.pttt');
    Route::get('/admin/pttt/suapt/{id}', [PhuongthucthanhtoanController::class, 'suaPTTT'])->name('sua.pttt');
    Route::put('/admin/pttt/capnhatpttt/{id}', [PhuongthucthanhtoanController::class, 'capNhatPTTT'])->name('capnhat.pttt');
    Route::delete('/admin/pttt/xoapt/{id}', [PhuongthucthanhtoanController::class, 'xoaPTTT'])->name('xoa.pttt');

    Route::get('/admin/magiamgia', [MagiamgiaController::class, 'hienThiMGG'])->name('listmgg');
    Route::get('/admin/magiamgia/themmagiamgia', [MagiamgiaController::class, 'trangThemMGG']);
    Route::post('/admin/magiamgia/themmagiamgia', [MagiamgiaController::class, 'taoMGG'])->name('them.mgg');
    Route::get('/admin/magiamgia/suamagiamgia/{id}', [MagiamgiaController::class, 'suaMGG'])->name('sua.mgg');
    Route::put('/admin/magiamgia/capnhatmagiamgia/{id}', [MagiamgiaController::class, 'capNhatMGG'])->name('capnhat.mgg');
    Route::post('/admin/magiamgia/capnhattrangthai/{id}', [MaGiamGiaController::class, 'capNhatTrangThai'])->name('capnhattrangthai.mgg');

    Route::delete('/admin/magiamgia/xoamagiamgia/{id}', [MagiamgiaController::class, 'xoaMGG'])->name('xoa.mgg');

    Route::get('/admin/donhang', [DonhangADMController::class, 'hienThiDonHang'])->name('listdonhang');
    Route::get('/admin/donhang/xacnhan/{id}', [DonhangADMController::class, 'xacNhan'])->name('xacnhan.donhang');
    Route::get('/admin/donhang/tuchoi/{id}', [DonhangADMController::class, 'tuChoi'])->name('tuchoi.donhang');
    Route::get('/admin/donhang/danggiao/{id}', [DonhangADMController::class, 'dangGiao'])->name('danggiao.donhang');
    Route::get('/admin/donhang/hoanthanh/{id}', [DonhangADMController::class, 'hoanThanh'])->name('hoanthanh.donhang');
    Route::get('/admin/donhang/hoantra/{id}', [DonhangADMController::class, 'hoanTra'])->name('hoantra.donhang');
    Route::get('/admin/donhang/chitiet/{id}', [DonhangADMController::class, 'chiTietDonHang'])->name('ct.donhang');
    Route::post('/admin/donhang/themdonhang', [DonhangADMController::class, 'taoDonHang'])->name('them.donhang');
    
    Route::get('/admin/kho', [TonkhoController::class, 'hienThiTonKho'])->name('listtonkho');
    Route::get('/admin/kho/phieunhap', [TonkhoController::class, 'hienThiPhieuNhap'])->name('listphieunhap');
    Route::get('/admin/kho/taophieunhap', [TonkhoController::class, 'trangTaoPhieuNhap']);
    Route::post('/admin/kho/taophieunhap', [TonkhoController::class, 'taoPhieuNhap'])->name('tao.phieunhap');
    Route::get('/admin/kho/taophieunhap/chitiet/{id}', [TonkhoController::class, 'chiTietPhieuNhap'])->name('ct.phieunhap');
    Route::get('/admin/timkiem-bienthe', [TonkhoController::class, 'timKiem'])->name('timkiem.bienthe');


 });
    //// ADMIN PHÂN QUYỀN NGƯỜI DÙNG
    Route::get('/admin/taikhoan', [UserController::class, 'hienThiTaiKhoan'])->name('listtaikhoan')->middleware('role:admin');
    Route::get('/admin/phanquyen', [UserController::class, 'trangPhanQuyen'])->middleware('role:admin');
    Route::post('/admin/phanquyen', [UserController::class, 'phanQuyen'])->name('phanquyen.taikhoan')->middleware('role:admin');
    Route::delete('/admin/phanquyen/xoaquyentaikhoan/{id}', [UserController::class, 'xoaQuyenTaiKhoan'])->name('xoa.quyentaikhoan')->middleware('role:admin');

    Route::get('/admin/quyen', [UserController::class, 'hienThiQuyen'])->name('listquyen')->middleware('role:admin');
    Route::get('/admin/quyentaikhoan', [UserController::class, 'hienThiQuyenTaiKhoan'])->name('listquyentaikhoan')->middleware('role:admin');

    Route::get('/admin/trangthemnguoidung', [UserController::class, 'trangThemNguoiDung'])->name('trang.themtaikhoan')->middleware('role:admin');
    Route::post('/admin/taonguoidung', [UserController::class, 'themNguoiDung'])->name('them.taikhoan')->middleware('role:admin');
    Route::get('/admin/suataikhoai/{id}', [UserController::class, 'formsua'])->name('sua.taikhoan')->middleware('role:admin');
    Route::put('/admin/capnhattaikhoai/{id}', [UserController::class, 'capNhatTaiKhoan'])->name('capnhat.taikhoan')->middleware('role:admin');
    Route::put('/admin/doimatkhau/{id}', [UserController::class, 'capNhatMatKhau'])->name('capnhat.doimatkhau')->middleware('role:admin');
    Route::delete('/admin/xoataikhoan/{id}', [UserController::class, 'xoaTaiKhoan'])->name('xoa.taikhoan')->middleware('role:admin');
    
    ///TRANG CHỦ MUA HÀNG
    Route::get('/', [HomeController::class, 'index'])->name('trangchu');
    Route::get('/trangchu', [HomeController::class, 'index'])->name('trangchu');
    Route::get('/trangchu', [HomeController::class, 'index_auth'])->middleware(['auth'])->name('home');
    Route::get('/trangchu/shop', [ShopController::class, 'index'])->name('pages.shop');
    Route::get('/search', [ShopController::class, 'search'])->name('search');

    Route::get('/trangchu/chitietsanpham/{id}', [HomeController::class, 'chiTietSanPham'])->name('pages.product_detail');

    Route::get('/trangchu/giohang', [GiohangController::class, 'cart'])->name('pages.cart');
    Route::post('/trangchu/themvaogiohang', [GiohangController::class, 'themVaoGioHang'])->name('them.giohang');
    Route::post('/trangchu/themvaogiohang/{id}', [GiohangController::class, 'themVaoGioHangTrangChu'])->name('them.giohang.trangchu');
    Route::put('/trangchu/giohang/capnhat', [GiohangController::class, 'capNhatGioHang'])->name('capnhat.giohang');
    Route::delete('/trangchu/giohang/xoakhoigiohang', [GiohangController::class, 'xoaKhoiGioHang'])->name('xoa.giohang');
    Route::delete('/trangchu/giohang/xoatatcagiohang', [GiohangController::class, 'xoaHetGioHang'])->name('xoatatca.giohang');
    Route::get('/trangchu/donhang/huydonhang/{id}', [DathangController::class, 'huyDonHang'])->name('huy.donhang');

    Route::post('/trangchu/yeuthich/them', [YeuthichController::class, 'themVaoWishlist'])->name('them.yeuthich');
    Route::get('/trangchu/yeuthich', [YeuthichController::class, 'hienThiWishlist'])->name('hienthi.wishlist');
    Route::delete('/trangchu/yeuthich/xoa', [YeuthichController::class, 'xoaKhoiWishlist'])->name('xoa.wishlist');
    Route::delete('/trangchu/yeuthich/xoatatca', [YeuthichController::class, 'xoaTatCaWishlist'])->name('xoatatca.wishlist');

    Route::get('/trangchu/dathang', [DathangController::class, 'index'])->middleware('auth')->name('index.checkout');
    Route::post('trangchu/dathang/apmagiamgia', [DathangController::class, 'apDungMaGiamGia'])->middleware('auth')->name('apdung.magiamgia');
    Route::post('trangchu/dathang/taodonhang', [DathangController::class, 'datHang'])->middleware('auth')->name('dathang');
    Route::post('/xoamagiam', [DathangController::class, 'xoaMaGiamGia'])->middleware('auth')->name('xoa.magiamgia');

    Route::get('/trangchu/dathang/chitietdonhang/{id}', [DonhangController::class, 'orderDetail'])->middleware('auth')->name('order.detail');
    Route::get('/trangchu/nguoidung/listdonhang', [DonhangController::class, 'userOrder'])->middleware('auth')->name('user.order');

    Route::post('/trangchu/binhluan', [HomeController::class, 'taoDanhGia'])->name('tao.danhgia');

////TÀI KHOẢN NGƯỜI DÙNG CHƯA ĐĂNG NHẬP
Route::middleware('guest')->group(function () {
    Route::get('dangky', [RegisterController::class, 'trangDangKy'])->name('register');
    Route::post('dangky', [RegisterController::class, 'dangKy']);

    Route::get('dangnhap', [AuthenticatedSessionController::class, 'trangDangNhap'])->name('login');
    Route::post('dangnhap', [AuthenticatedSessionController::class, 'dangNhap']);

    Route::get('datlaimatkhau', [PasswordResetLinkController::class, 'trangDatLaiMatKhau'])->name('password.request');
    Route::post('datlaimatkhau', [PasswordResetLinkController::class, 'guiMail'])->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
    
});

/////THÔNG TIN TÀI KHOẢN NGƯỜI DÙNG ĐÃ ĐĂNG NHẬP
Route::middleware('auth')->group(function () {
    Route::get('/thongtintaikhoan', [ProfileController::class, 'thongTinNguoiDung'])->name('profile.edit');
    Route::patch('/thongtintaikhoan', [ProfileController::class, 'capNhatThongTinNguoiDung'])->name('profile.update');
    Route::put('doimatkhau', [PasswordController::class, 'doiMatKhau'])->name('password.update');

    Route::post('dangxuat', [AuthenticatedSessionController::class, 'dangXuat'])->name('logout');

    Route::get('/vnpay/payment/{orderId}', [VNPayController::class, 'vnpayPayment'])->name('vnpay.payment');
    Route::get('/vnpay/return', [VNPayController::class, 'vnpayReturn'])->name('vnpay.return');
   
});




