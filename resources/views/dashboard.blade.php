<!DOCTYPE html>
<html lang="en">
    <head>

        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>ThaiTuan - LVTN</title>

        <!-- Custom fonts for this template-->
        <link href="{{ asset('admin/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
        <link
            href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
            rel="stylesheet">

        <!-- Custom styles for this template-->
        <link href="{{ asset('admin/css/sb-admin-2.min.css')}}" rel="stylesheet">

    </head>

    <body id="page-top">

        <!-- Page Wrapper -->
        <div id="wrapper">

            <!-- Sidebar -->
            <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

                <!-- Sidebar - Brand -->
                <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('admin')}}">
                    <div class="sidebar-brand-icon rotate-n-15">
                        <i class="fas fa-laugh-wink"></i>
                    </div>
                    <div class="sidebar-brand-text mx-3">POSSTORE <sup></sup></div>
                </a>

                <!-- Divider -->
                <hr class="sidebar-divider my-0">
                <li class="nav-item active">
                    <a class="nav-link" href="{{route('trangchu')}}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Trang Chủ</span></a>
                </li>
                <hr class="sidebar-divider">
                <li class="nav-item active">
                    <a class="nav-link" href="{{route('admin')}}">
                        <i class="fas fa-fw fa-tachometer-alt"></i>
                        <span>Thống Kê</span></a>
                </li>
                <hr class="sidebar-divider">
                <!-- Heading -->
                <div class="sidebar-heading">
                    Interface
                </div>

                <!-- Nav Item - Pages Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listsanpham') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý sản phẩm</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listtonkho') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý kho</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listdonhang') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý đơn hàng</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listmau') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý màu sắc</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listphienban') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý phiên bản</span>
                    </a>
                </li>
                
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listdanhmuc') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý danh mục</span>
                    </a>
                </li>

                <!-- Nav Item - Utilities Collapse Menu -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listthuonghieu') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý thương hiệu</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listnhacungcap') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý nhà cung cấp</span>
                    </a>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listhtvc') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Hình thức vận chuyển</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listmgg') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý mã giảm giá</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('listpttt') }}">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Phương thức thanh toán</span>
                    </a>
                </li>

                @if(Auth::user()->hasRole('admin'))
                <li class="nav-item">
                    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseUser" aria-expanded="true" aria-controls="collapseAnother">
                        <i class="fas fa-fw fa-folder"></i>
                        <span>Quản lý tài khoản</span>
                    </a>
                    <div id="collapseUser" class="collapse" aria-labelledby="headingAnother" data-parent="#accordionSidebar">
                        <div class="bg-white py-2 collapse-inner rounded">
                            <a class="collapse-item" href="{{route('listtaikhoan')}}">Danh sách tài khoản</a>
                            <a class="collapse-item" href="{{route('listquyen')}}">Danh sách quyền</a>
                            <a class="collapse-item" href="{{route('listquyentaikhoan')}}">Danh sách quyền tài khoản</a>
                            <a class="collapse-item" href="{{route('phanquyen.taikhoan')}}" >Phân quyền</a>
                        </div>
                    </div>
                </li>
                @endif

                

                <!-- Divider -->
                <hr class="sidebar-divider d-none d-md-block">

                <!-- Sidebar Toggler (Sidebar) -->
                <div class="text-center d-none d-md-inline">
                    <button class="rounded-circle border-0" id="sidebarToggle"></button>
                </div>
            </ul>

            <!-- Content Wrapper -->
            <div id="content-wrapper" class="d-flex flex-column">

                <!-- Main Content -->
                <div id="content">

                    <!-- Topbar -->
                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                        <!-- Sidebar Toggle (Topbar) -->
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>


                        <!-- Topbar Navbar -->
                        <ul class="navbar-nav ml-auto">

                            <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                            <li class="nav-item dropdown no-arrow d-sm-none">
                                <a class="nav-link dropdown-toggle" href="#" id="searchDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-search fa-fw"></i>
                                </a>
                                <!-- Dropdown - Messages -->
                                <div class="dropdown-menu dropdown-menu-right p-3 shadow animated--grow-in" aria-labelledby="searchDropdown">
                                    <form class="form-inline mr-auto w-100 navbar-search">
                                        <div class="input-group">
                                            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                                            <div class="input-group-append">
                                                <button class="btn btn-primary" type="button">
                                                    <i class="fas fa-search fa-sm"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </li>

                            <div class="topbar-divider d-none d-sm-block"></div>

                            <!-- Nav Item - User Information -->
                            <li class="nav-item dropdown no-arrow">
                                <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <span class="font-bold" style="font-weight: bold;" class="mr-2 d-none d-lg-inline text-gray-600 small">{{Auth::user()->HoTen}}</span>
                                </a>
                                <!-- Dropdown - User Information -->
                                <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                    <a>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <x-dropdown-link :href="route('logout')" style="font-weight: bold;" onclick="event.preventDefault();
                                                            this.closest('form').submit();">
                                                {{ __('Đăng Xuất') }}
                                            </x-dropdown-link>
                                        </form>
                                    </a>
                                </div>
                            </li>

                        </ul>

                    </nav>
                    <!-- End of Topbar -->

                    @yield('thongke')
                    @yield('listdanhmuc')
                    @yield('themdanhmuc')
                    @yield('suadanhmuc')
                    @yield('listnhacungcap')
                    @yield('themnhacungcap')
                    @yield('listthuonghieu')
                    @yield('themthuonghieu')
                    @yield('listsanpham')
                    @yield('themsanpham')
                    @yield('hinhanhsanpham')
                    @yield('thongsokythuat')
                    @yield('suathuonghieu')
                    @yield('suanhacungcap')
                    @yield('listmgg')
                    @yield('listpttt')
                    @yield('listhtvc')
                    @yield('themmgg')
                    @yield('themhtvc')
                    @yield('thempttt')
                    @yield('listdonhang')
                    @yield('themdonhang')
                    @yield('xemchitiet')
                    @yield('listtaikhoan')
                    @yield('quyentaikhoan')
                    @yield('listquyen')
                    @yield('listquyentaikhoan')
                    @yield('suahinhanh')
                    @yield('suathongso')
                    @yield('themthongso')
                    @yield('themtaikhoan')
                    @yield('baocaodoanhthu')
                    @yield('suadonhang')
                    @yield('suasanpham')
                    @yield('suapttt')
                    @yield('suahtvc')
                    @yield('suamgg')
                    @yield('themhinhanh')
                    @yield('suataikhoan')
                    @yield('listbienthe')
                    @yield('thembienthe')
                    @yield('suabienthe')
                    @yield('listmau')
                    @yield('themmau')
                    @yield('suamau')
                    @yield('listphienban')
                    @yield('themphienban')
                    @yield('suaphienban')
                    @yield('tonkho')
                    @yield('listphieunhap')
                    @yield('taophieunhap')
                    @yield('chitietphieunhap')
                    @yield('chitiet_bienthe')
                    @yield('thongke_ngay')
                    @yield('listcate')

                </div>
                <!-- End of Main Content -->
            </div>
            <!-- End of Content Wrapper -->
        </div>
        
        <!-- Scroll to Top Button-->
        <a class="scroll-to-top rounded" href="#page-top">
            <i class="fas fa-angle-up"></i>
        </a>

        <!-- Bootstrap core JavaScript-->
        <script src="{{asset('admin/vendor/jquery/jquery.min.js')}}"></script>
        <script src="{{asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

        <!-- Core plugin JavaScript-->
        <script src="{{asset('admin/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

        <!-- Custom scripts for all pages-->
        <script src="{{asset('admin/js/sb-admin-2.min.js')}}"></script>

        <!-- Page level plugins -->
        <script src="{{asset('admin/vendor/chart.js/Chart.min.js')}}"></script>

        <!-- Page level custom scripts -->
        <script src="{{asset('admin/js/demo/chart-area-demo.js')}}"></script>
        <script src="{{asset('admin/js/demo/chart-pie-demo.js')}}"></script>

    </body>

</html>
