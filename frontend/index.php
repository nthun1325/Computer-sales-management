<?php
/**
 * Điểm vào chính - Routing (gọi API Node.js)
 */
ob_start();
session_start();

// Nạp cấu hình & helpers
require_once __DIR__ . '/config/config.php';

// Nạp controllers
require_once THU_MUC_DIEU_KHIEN . '/ProductController.php';
require_once THU_MUC_DIEU_KHIEN . '/AuthController.php';
require_once THU_MUC_DIEU_KHIEN . '/CartController.php';
require_once THU_MUC_DIEU_KHIEN . '/OrderController.php';

// Lấy trang hiện tại
$trang = $_GET['trang'] ?? 'trang-chu';

// Header
include THU_MUC_GIAO_DIEN . '/layouts/header.php';

// Routing
switch ($trang) {
    // Trang chủ
    case 'trang-chu':
        include THU_MUC_GIAO_DIEN . '/home/index.php';
        break;

    // Sản phẩm
    case 'san-pham':
        $dk = new ProductController();
        $dk->danhSach();
        break;

    case 'chi-tiet-san-pham':
        $dk = new ProductController();
        $dk->chiTiet();
        break;

    case 'tim-kiem':
        $dk = new ProductController();
        $dk->timKiem();
        break;

    // Giỏ hàng
    case 'gio-hang':
        $dk = new CartController();
        $dk->hienThi();
        break;

    case 'them-gio-hang':
        $dk = new CartController();
        $dk->themVaoGio();
        break;

    case 'cap-nhat-gio-hang':
        $dk = new CartController();
        $dk->capNhat();
        break;

    case 'xoa-gio-hang':
        $dk = new CartController();
        $dk->xoaSanPham();
        break;

    case 'xoa-tat-ca-gio-hang':
        $dk = new CartController();
        $dk->xoaTatCa();
        break;

    // Xác thực
    case 'dang-nhap':
        $dk = new AuthController();
        $dk->dangNhap();
        break;

    case 'dang-ky':
        $dk = new AuthController();
        $dk->dangKy();
        break;

    case 'dang-xuat':
        $dk = new AuthController();
        $dk->dangXuat();
        break;

    case 'tai-khoan':
        $dk = new AuthController();
        $dk->panel();
        break;

    case 'doi-mat-khau':
        $dk = new AuthController();
        $dk->doiMatKhau();
        break;

    case 'thong-tin':
        $dk = new AuthController();
        $dk->thongTinCaNhan();
        break;

    // Đơn hàng
    case 'thanh-toan':
        $dk = new OrderController();
        $dk->thanhToan();
        break;

    case 'lich-su-don-hang':
        $dk = new OrderController();
        $dk->lichSu();
        break;

    case 'chi-tiet-don-hang':
        $dk = new OrderController();
        $dk->chiTiet();
        break;

    // Trang tĩnh
    case 'gioi-thieu':
        $tieu_de = 'Giới thiệu - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/gioi-thieu.php';
        break;

    case 'lien-he':
        $tieu_de = 'Liên hệ - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/lien-he.php';
        break;

    case 'chinh-sach-bao-hanh':
        $tieu_de = 'Chính sách bảo hành - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/bao-hanh.php';
        break;

    case 'chinh-sach-doi-tra':
        $tieu_de = 'Chính sách đổi trả - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/doi-tra.php';
        break;

    case 'chinh-sach-van-chuyen':
        $tieu_de = 'Chính sách vận chuyển - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/van-chuyen.php';
        break;

    case 'chinh-sach-bao-mat':
        $tieu_de = 'Chính sách bảo mật - ' . TEN_TRANG;
        include THU_MUC_GIAO_DIEN . '/pages/bao-mat.php';
        break;

    // Trang 404
    default:
        include THU_MUC_GIAO_DIEN . '/errors/404.php';
        break;
}

// Footer
include THU_MUC_GIAO_DIEN . '/layouts/footer.php';
