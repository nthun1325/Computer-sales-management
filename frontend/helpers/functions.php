<?php
/**
 * Hàm hỗ trợ (Helper Functions)
 */

/**
 * Định dạng tiền VNĐ
 */
function dinhDangTien($gia)
{
    return number_format($gia, 0, ',', '.') . 'đ';
}

/**
 * Đặt thông báo flash
 */
function datThongBao($loai, $noi_dung)
{
    $_SESSION['thong_bao'] = [
        'loai' => $loai,
        'noi_dung' => $noi_dung,
    ];
}

/**
 * Lấy và xóa thông báo flash
 */
function layThongBao()
{
    if (isset($_SESSION['thong_bao'])) {
        $tb = $_SESSION['thong_bao'];
        unset($_SESSION['thong_bao']);
        return $tb;
    }
    return null;
}

/**
 * Kiểm tra đã đăng nhập
 */
function daDangNhap()
{
    return isset($_SESSION['jwt_token']) && isset($_SESSION['nguoi_dung']);
}

/**
 * Kiểm tra là quản trị
 */
function laQuanTri()
{
    return daDangNhap() && ($_SESSION['nguoi_dung']['vai_tro'] ?? '') === 'quan_tri';
}

/**
 * Yêu cầu đăng nhập
 */
function yeuCauDangNhap()
{
    if (!daDangNhap()) {
        datThongBao('loi', 'Bạn cần đăng nhập');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=dang-nhap');
    }
}

/**
 * Yêu cầu quyền quản trị
 */
function yeuCauQuanTri()
{
    if (!laQuanTri()) {
        datThongBao('loi', 'Bạn không có quyền truy cập');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php');
    }
}

/**
 * Chuyển hướng
 */
function chuyenHuong($url)
{
    header('Location: ' . $url);
    exit;
}

/**
 * Lấy nhãn trạng thái đơn hàng (HTML badge)
 */
function layNhanTrangThaiDon($trang_thai)
{
    $nhan = [
        'cho_xu_ly' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700"><i class="fas fa-clock"></i> Chờ xử lý</span>',
        'da_xac_nhan' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-700"><i class="fas fa-check"></i> Đã xác nhận</span>',
        'dang_giao' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700"><i class="fas fa-truck"></i> Đang giao</span>',
        'da_giao' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700"><i class="fas fa-check-double"></i> Đã giao</span>',
        'da_huy' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-700"><i class="fas fa-times"></i> Đã hủy</span>',
    ];
    return $nhan[$trang_thai] ?? '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700">' . $trang_thai . '</span>';
}

/**
 * Lấy nhãn phương thức thanh toán
 */
function layNhanThanhToan($phuong_thuc)
{
    $nhan = [
        'tien_mat' => 'Thanh toán khi nhận hàng (COD)',
        'chuyen_khoan' => 'Chuyển khoản ngân hàng',
        'momo' => 'Ví MoMo',
    ];
    return $nhan[$phuong_thuc] ?? $phuong_thuc;
}

/**
 * Lấy số lượng giỏ hàng
 */
function soLuongGioHang()
{
    if (!isset($_SESSION['gio_hang']) || empty($_SESSION['gio_hang'])) {
        return 0;
    }
    $tong = 0;
    foreach ($_SESSION['gio_hang'] as $item) {
        $tong += $item['so_luong'];
    }
    return $tong;
}

/**
 * Lấy danh mục cho menu (cached trong session, refresh mỗi 5 phút)
 */
function layDanhMucMenu()
{
    $cache_key = 'danh_muc_menu';
    $cache_time = 'danh_muc_menu_time';

    if (
        isset($_SESSION[$cache_key]) &&
        isset($_SESSION[$cache_time]) &&
        (time() - $_SESSION[$cache_time]) < 300
    ) {
        return $_SESSION[$cache_key];
    }

    $result = ApiClient::get('/danh-muc');
    $danhMuc = $result['data'] ?? [];

    $_SESSION[$cache_key] = $danhMuc;
    $_SESSION[$cache_time] = time();

    return $danhMuc;
}
