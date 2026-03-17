<?php
/**
 * Controller Quản trị - Gọi API Admin
 */
class AdminController
{
    private $token;

    public function __construct()
    {
        $this->token = ApiClient::getToken();
    }

    // ========= BẢNG ĐIỀU KHIỂN =========

    public function bangDieuKhien()
    {
        $result = ApiClient::get('/admin/thong-ke/tong-quan', [], $this->token);
        // API trả về: {doanh_thu, tong_don, tong_san_pham, tong_nguoi_dung, doanh_thu_hom_nay, don_hom_nay, gia_tri_trung_binh}
        $thong_ke = [
            'tong_san_pham' => $result['tong_san_pham'] ?? 0,
            'tong_don_hang' => $result['tong_don'] ?? 0,
            'tong_nguoi_dung' => $result['tong_nguoi_dung'] ?? 0,
            'doanh_thu_thang' => $result['doanh_thu'] ?? 0,
            'doanh_thu_ngay' => $result['doanh_thu_hom_nay'] ?? 0,
            'don_hom_nay' => $result['don_hom_nay'] ?? 0,
        ];

        // Đơn hàng gần đây
        $donResult = ApiClient::get('/admin/thong-ke/don-hang-gan-day', [], $this->token);
        $thong_ke['don_hang_moi'] = $donResult['data'] ?? [];

        require THU_MUC_GIAO_DIEN . '/admin/dashboard.php';
    }

    // ========= SẢN PHẨM =========

    public function danhSachSanPham()
    {
        $params = [];
        if (!empty($_GET['so_trang'])) $params['trang'] = $_GET['so_trang'];
        if (!empty($_GET['tu_khoa'])) $params['tu_khoa'] = $_GET['tu_khoa'];

        $result = ApiClient::get('/san-pham', $params);
        $san_pham = $result['san_pham'] ?? [];
        $phan_trang = $result['phan_trang'] ?? [];
        $tong_trang = $phan_trang['tong_trang'] ?? 1;
        $trang_hien_tai = $phan_trang['trang_hien_tai'] ?? (isset($_GET['so_trang']) ? (int)$_GET['so_trang'] : 1);

        require THU_MUC_GIAO_DIEN . '/admin/products/list.php';
    }

    public function themSanPham()
    {
        // Lấy danh mục và thương hiệu
        $dmResult = ApiClient::get('/danh-muc');
        $danh_muc = $dmResult['data'] ?? [];
        $thResult = ApiClient::get('/thuong-hieu');
        $thuong_hieu = $thResult['data'] ?? [];

        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ten_san_pham' => $_POST['ten_san_pham'] ?? '',
                'ma_danh_muc' => $_POST['ma_danh_muc'] ?? '',
                'ma_thuong_hieu' => $_POST['ma_thuong_hieu'] ?? '',
                'gia' => $_POST['gia'] ?? 0,
                'gia_khuyen_mai' => $_POST['gia_khuyen_mai'] ?? 0,
                'so_luong' => $_POST['so_luong'] ?? 0,
                'mo_ta' => $_POST['mo_ta'] ?? '',
                'noi_bat' => isset($_POST['noi_bat']) ? 1 : 0,
                'trang_thai' => $_POST['trang_thai'] ?? 1,
                'ma_sku' => $_POST['ma_sku'] ?? '',
            ];

            $files = [];
            if (!empty($_FILES['hinh_anh']['tmp_name'])) {
                $files['hinh_anh'] = $_FILES['hinh_anh'];
            }

            $result = ApiClient::upload('/san-pham', $data, $files, $this->token);

            if ($result['success']) {
                datThongBao('thanh_cong', 'Thêm sản phẩm thành công');
                chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=san-pham');
            } else {
                $loi = $result['loi'] ?? 'Thêm sản phẩm thất bại';
            }
        }

        require THU_MUC_GIAO_DIEN . '/admin/products/create.php';
    }

    public function suaSanPham()
    {
        $ma = $_GET['ma'] ?? 0;
        if (empty($ma)) {
            chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=san-pham');
        }

        // Lấy thông tin sản phẩm
        $result = ApiClient::get('/san-pham/' . $ma);
        if (!$result['success']) {
            datThongBao('loi', 'Không tìm thấy sản phẩm');
            chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=san-pham');
        }
        $san_pham = $result['san_pham'] ?? [];

        // Lấy danh mục và thương hiệu
        $dmResult = ApiClient::get('/danh-muc');
        $danh_muc = $dmResult['data'] ?? [];
        $thResult = ApiClient::get('/thuong-hieu');
        $thuong_hieu = $thResult['data'] ?? [];

        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ten_san_pham' => $_POST['ten_san_pham'] ?? '',
                'ma_danh_muc' => $_POST['ma_danh_muc'] ?? '',
                'ma_thuong_hieu' => $_POST['ma_thuong_hieu'] ?? '',
                'gia' => $_POST['gia'] ?? 0,
                'gia_khuyen_mai' => $_POST['gia_khuyen_mai'] ?? 0,
                'so_luong' => $_POST['so_luong'] ?? 0,
                'mo_ta' => $_POST['mo_ta'] ?? '',
                'noi_bat' => isset($_POST['noi_bat']) ? 1 : 0,
                'trang_thai' => $_POST['trang_thai'] ?? 1,
                'ma_sku' => $_POST['ma_sku'] ?? '',
            ];

            $files = [];
            if (!empty($_FILES['hinh_anh']['tmp_name'])) {
                $files['hinh_anh'] = $_FILES['hinh_anh'];
            }

            $result = ApiClient::uploadPut('/san-pham/' . $ma, $data, $files, $this->token);

            if ($result['success']) {
                datThongBao('thanh_cong', 'Cập nhật sản phẩm thành công');
                chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=san-pham');
            } else {
                $loi = $result['loi'] ?? 'Cập nhật sản phẩm thất bại';
            }
        }

        require THU_MUC_GIAO_DIEN . '/admin/products/edit.php';
    }

    public function xoaSanPham()
    {
        $ma = $_GET['ma'] ?? 0;
        $result = ApiClient::delete('/san-pham/' . $ma, $this->token);

        if ($result['success']) {
            datThongBao('thanh_cong', 'Đã xóa sản phẩm');
        } else {
            datThongBao('loi', $result['loi'] ?? 'Xóa sản phẩm thất bại');
        }
        chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=san-pham');
    }

    // ========= DANH MỤC =========

    public function danhSachDanhMuc()
    {
        $result = ApiClient::get('/admin/danh-muc', [], $this->token);
        $danh_muc = $result['data'] ?? [];

        $loi = null;

        // Xử lý thêm danh mục
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $addResult = ApiClient::post('/admin/danh-muc', [
                'ten_danh_muc' => $_POST['ten_danh_muc'] ?? '',
                'mo_ta' => $_POST['mo_ta'] ?? '',
                'danh_muc_cha' => $_POST['danh_muc_cha'] ?? null,
            ], $this->token);

            if ($addResult['success']) {
                datThongBao('thanh_cong', 'Thêm danh mục thành công');
                chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=danh-muc');
            } else {
                $loi = $addResult['loi'] ?? 'Thêm danh mục thất bại';
            }
        }

        require THU_MUC_GIAO_DIEN . '/admin/categories/list.php';
    }

    public function themDanhMuc()
    {
        // Thêm danh mục POST redirect về danhSachDanhMuc
        $this->danhSachDanhMuc();
    }

    public function xoaDanhMuc()
    {
        $ma = $_GET['ma'] ?? 0;
        $result = ApiClient::delete('/admin/danh-muc/' . $ma, $this->token);

        if ($result['success']) {
            datThongBao('thanh_cong', 'Đã xóa danh mục');
        } else {
            datThongBao('loi', $result['loi'] ?? 'Xóa danh mục thất bại');
        }
        chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=danh-muc');
    }

    // ========= ĐƠN HÀNG =========

    public function danhSachDonHang()
    {
        $params = [];
        if (!empty($_GET['trang_thai'])) $params['trang_thai'] = $_GET['trang_thai'];

        $result = ApiClient::get('/admin/don-hang', $params, $this->token);
        $don_hang = $result['don_hang'] ?? [];
        $phan_trang = $result['phan_trang'] ?? [];
        $tong_trang = $phan_trang['tong_trang'] ?? 1;
        $trang_hien_tai = $phan_trang['trang_hien_tai'] ?? (isset($_GET['so_trang']) ? (int)$_GET['so_trang'] : 1);

        require THU_MUC_GIAO_DIEN . '/admin/orders/list.php';
    }

    public function chiTietDonHang()
    {
        $ma = $_GET['ma'] ?? 0;
        $result = ApiClient::get('/don-hang/' . $ma, [], $this->token);

        if (!$result['success']) {
            datThongBao('loi', 'Không tìm thấy đơn hàng');
            chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=don-hang');
        }

        $don_hang = $result['don_hang'] ?? [];
        $chi_tiet = $result['chi_tiet'] ?? [];

        require THU_MUC_GIAO_DIEN . '/admin/orders/detail.php';
    }

    public function capNhatDonHang()
    {
        $ma = $_GET['ma'] ?? 0;
        $trang_thai = $_POST['trang_thai'] ?? '';

        $result = ApiClient::put('/admin/don-hang/' . $ma . '/trang-thai', [
            'trang_thai' => $trang_thai,
        ], $this->token);

        if ($result['success']) {
            datThongBao('thanh_cong', 'Đã cập nhật trạng thái đơn hàng');
        } else {
            datThongBao('loi', $result['loi'] ?? 'Cập nhật thất bại');
        }
        chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=chi-tiet-don-hang&ma=' . $ma);
    }

    // ========= NGƯỜI DÙNG =========

    public function danhSachNguoiDung()
    {
        $trang_hien_tai = isset($_GET['so_trang']) ? (int)$_GET['so_trang'] : 1;
        $result = ApiClient::get('/admin/nguoi-dung', [], $this->token);
        $nguoi_dung = $result['data'] ?? [];
        $tong_trang = $result['tong_trang'] ?? 1;

        require THU_MUC_GIAO_DIEN . '/admin/users/list.php';
    }

    public function themNguoiDung()
    {
        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $result = ApiClient::post('/admin/nguoi-dung', [
                'ho_ten' => $_POST['ho_ten'] ?? '',
                'email' => $_POST['email'] ?? '',
                'mat_khau' => $_POST['mat_khau'] ?? '',
                'dien_thoai' => $_POST['dien_thoai'] ?? '',
                'dia_chi' => $_POST['dia_chi'] ?? '',
                'vai_tro' => $_POST['vai_tro'] ?? 'khach_hang',
            ], $this->token);

            if ($result['success']) {
                datThongBao('thanh_cong', 'Thêm người dùng thành công');
                chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=nguoi-dung');
            } else {
                $loi = $result['loi'] ?? 'Thêm người dùng thất bại';
            }
        }

        require THU_MUC_GIAO_DIEN . '/admin/users/create.php';
    }

    public function suaNguoiDung()
    {
        $ma = $_GET['ma'] ?? 0;

        // Lấy danh sách để tìm user cần sửa
        $listResult = ApiClient::get('/admin/nguoi-dung/' . $ma, [], $this->token);
        $nguoi_dung = null;
        if ($listResult['success']) {
            $nguoi_dung = $listResult;
            unset($nguoi_dung['success'], $nguoi_dung['http_code']);
        }

        if (!$nguoi_dung) {
            datThongBao('loi', 'Không tìm thấy người dùng');
            chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=nguoi-dung');
        }

        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ho_ten' => $_POST['ho_ten'] ?? '',
                'dien_thoai' => $_POST['dien_thoai'] ?? '',
                'dia_chi' => $_POST['dia_chi'] ?? '',
                'vai_tro' => $_POST['vai_tro'] ?? 'khach_hang',
                'trang_thai' => $_POST['trang_thai'] ?? 1,
            ];

            // Chỉ gửi mật khẩu nếu có nhập
            if (!empty($_POST['mat_khau'])) {
                $data['mat_khau'] = $_POST['mat_khau'];
            }

            $result = ApiClient::put('/admin/nguoi-dung/' . $ma, $data, $this->token);

            if ($result['success']) {
                datThongBao('thanh_cong', 'Cập nhật người dùng thành công');
                chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=nguoi-dung');
            } else {
                $loi = $result['loi'] ?? 'Cập nhật thất bại';
            }
        }

        require THU_MUC_GIAO_DIEN . '/admin/users/edit.php';
    }

    public function xoaNguoiDung()
    {
        $ma = $_GET['ma'] ?? 0;
        $result = ApiClient::delete('/admin/nguoi-dung/' . $ma, $this->token);

        if ($result['success']) {
            datThongBao('thanh_cong', 'Đã xóa người dùng');
        } else {
            datThongBao('loi', $result['loi'] ?? 'Xóa người dùng thất bại');
        }
        chuyenHuong(DUONG_DAN_TRANG . '/admin/index.php?trang=nguoi-dung');
    }

    // ========= THỐNG KÊ =========

    public function thongKe()
    {
        $tu_ngay = $_GET['tu_ngay'] ?? '';
        $den_ngay = $_GET['den_ngay'] ?? '';
        $nam = $_GET['nam'] ?? date('Y');

        $params = ['nam' => $nam];
        if ($tu_ngay) $params['tu_ngay'] = $tu_ngay;
        if ($den_ngay) $params['den_ngay'] = $den_ngay;

        // Lấy tổng quan
        // API trả về: {doanh_thu, tong_don, tong_san_pham, tong_nguoi_dung, doanh_thu_hom_nay, don_hom_nay, gia_tri_trung_binh}
        $tongQuanResult = ApiClient::get('/admin/thong-ke/tong-quan', $params, $this->token);

        $tong_doanh_thu = ['doanh_thu' => $tongQuanResult['doanh_thu'] ?? 0, 'tong_don' => $tongQuanResult['tong_don'] ?? 0];
        $doanh_thu_thang = ['doanh_thu' => $tongQuanResult['doanh_thu'] ?? 0, 'tong_don' => $tongQuanResult['tong_don'] ?? 0];
        $don_hom_nay = ['doanh_thu' => $tongQuanResult['doanh_thu_hom_nay'] ?? 0, 'so_don' => $tongQuanResult['don_hom_nay'] ?? 0];
        $tong_nguoi_dung = $tongQuanResult['tong_nguoi_dung'] ?? 0;
        $tong_don_hang = $tongQuanResult['tong_don'] ?? 0;
        $gia_tri_tb = $tongQuanResult['gia_tri_trung_binh'] ?? 0;

        // Doanh thu theo tháng
        $dtThangResult = ApiClient::get('/admin/thong-ke/doanh-thu', ['nam' => $nam], $this->token);
        $doanh_thu_theo_thang = $dtThangResult['data'] ?? [];

        // Đơn theo trạng thái
        $ttResult = ApiClient::get('/admin/thong-ke/trang-thai', $params, $this->token);
        $don_theo_trang_thai = $ttResult['data'] ?? [];

        // Sản phẩm bán chạy
        $spResult = ApiClient::get('/admin/thong-ke/san-pham-ban-chay', $params, $this->token);
        $san_pham_ban_chay = $spResult['data'] ?? [];

        // Top khách hàng
        $khResult = ApiClient::get('/admin/thong-ke/top-khach-hang', $params, $this->token);
        $top_khach_hang = $khResult['data'] ?? [];

        // Đơn hàng gần đây
        $dhResult = ApiClient::get('/admin/thong-ke/don-hang-gan-day', [], $this->token);
        $don_hang_gan_day = $dhResult['data'] ?? [];

        // Doanh thu theo ngày (khi lọc)
        $doanh_thu_theo_ngay = [];
        if ($tu_ngay && $den_ngay) {
            $dtNgayResult = ApiClient::get('/admin/thong-ke/doanh-thu-ngay', [
                'tu_ngay' => $tu_ngay,
                'den_ngay' => $den_ngay,
            ], $this->token);
            $doanh_thu_theo_ngay = $dtNgayResult['data'] ?? [];
        }

        require THU_MUC_GIAO_DIEN . '/admin/statistics.php';
    }

    public function thongKeChiTiet()
    {
        $tu_ngay = $_GET['tu_ngay'] ?? '';
        $den_ngay = $_GET['den_ngay'] ?? '';
        $nam = $_GET['nam'] ?? date('Y');

        $params = ['nam' => $nam];
        if ($tu_ngay) $params['tu_ngay'] = $tu_ngay;
        if ($den_ngay) $params['den_ngay'] = $den_ngay;

        // Doanh thu theo tháng
        $dtThangResult = ApiClient::get('/admin/thong-ke/doanh-thu', ['nam' => $nam], $this->token);
        $doanh_thu_theo_thang = $dtThangResult['data'] ?? [];

        // Sản phẩm bán chạy
        $spResult = ApiClient::get('/admin/thong-ke/san-pham-ban-chay', $params, $this->token);
        $san_pham_ban_chay = $spResult['data'] ?? [];

        // Top khách hàng
        $khResult = ApiClient::get('/admin/thong-ke/top-khach-hang', $params, $this->token);
        $top_khach_hang = $khResult['data'] ?? [];

        // Người dùng theo tháng
        $ndResult = ApiClient::get('/admin/thong-ke/nguoi-dung', ['nam' => $nam], $this->token);
        $nguoi_dung_theo_thang = $ndResult['data'] ?? [];

        require THU_MUC_GIAO_DIEN . '/admin/statistics-detail.php';
    }
}
