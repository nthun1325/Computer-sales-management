<?php
/**
 * Controller Giỏ hàng - Session-based + API product info
 */
class CartController
{
    /**
     * Hiển thị giỏ hàng
     */
    public function hienThi()
    {
        $san_pham_gio_hang = $this->laySanPhamGioHang();
        $tong_tien = $this->tinhTongTien($san_pham_gio_hang);

        require THU_MUC_GIAO_DIEN . '/cart/index.php';
    }

    /**
     * Thêm vào giỏ
     */
    public function themVaoGio()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            chuyenHuong(DUONG_DAN_TRANG . '/index.php');
        }

        $ma_san_pham = $_POST['ma_san_pham'] ?? 0;
        $so_luong = max(1, intval($_POST['so_luong'] ?? 1));

        if (empty($ma_san_pham)) {
            chuyenHuong(DUONG_DAN_TRANG . '/index.php');
        }

        if (!isset($_SESSION['gio_hang'])) {
            $_SESSION['gio_hang'] = [];
        }

        if (isset($_SESSION['gio_hang'][$ma_san_pham])) {
            $_SESSION['gio_hang'][$ma_san_pham]['so_luong'] += $so_luong;
        } else {
            $_SESSION['gio_hang'][$ma_san_pham] = [
                'so_luong' => $so_luong,
            ];
        }

        datThongBao('thanh_cong', 'Đã thêm vào giỏ hàng');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
    }

    /**
     * Cập nhật số lượng
     */
    public function capNhat()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
        }

        $ma_san_pham = $_POST['ma_san_pham'] ?? 0;
        $so_luong = intval($_POST['so_luong'] ?? 0);

        if (isset($_SESSION['gio_hang'][$ma_san_pham])) {
            if ($so_luong <= 0) {
                unset($_SESSION['gio_hang'][$ma_san_pham]);
            } else {
                $_SESSION['gio_hang'][$ma_san_pham]['so_luong'] = $so_luong;
            }
        }

        chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
    }

    /**
     * Xóa sản phẩm khỏi giỏ
     */
    public function xoaSanPham()
    {
        $ma_san_pham = $_GET['ma_san_pham'] ?? 0;

        if (isset($_SESSION['gio_hang'][$ma_san_pham])) {
            unset($_SESSION['gio_hang'][$ma_san_pham]);
        }

        datThongBao('thanh_cong', 'Đã xóa sản phẩm khỏi giỏ hàng');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
    }

    /**
     * Xóa tất cả giỏ hàng
     */
    public function xoaTatCa()
    {
        unset($_SESSION['gio_hang']);
        datThongBao('thanh_cong', 'Đã xóa toàn bộ giỏ hàng');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
    }

    /**
     * Lấy sản phẩm giỏ hàng với thông tin đầy đủ từ API
     */
    public function laySanPhamGioHang()
    {
        if (empty($_SESSION['gio_hang'])) {
            return [];
        }

        $san_pham_gio_hang = [];

        foreach ($_SESSION['gio_hang'] as $ma => $item) {
            $result = ApiClient::get('/san-pham/' . $ma);
            if ($result['success'] && !empty($result['san_pham'])) {
                $sp = $result['san_pham'];
                $sp['so_luong'] = $item['so_luong'];
                // Dùng giá khuyến mãi nếu có
                $sp['gia'] = (!empty($sp['gia_khuyen_mai']) && $sp['gia_khuyen_mai'] > 0)
                    ? $sp['gia_khuyen_mai']
                    : $sp['gia'];
                $san_pham_gio_hang[$ma] = $sp;
            } else {
                // Sản phẩm không còn tồn tại → xóa khỏi giỏ
                unset($_SESSION['gio_hang'][$ma]);
            }
        }

        return $san_pham_gio_hang;
    }

    /**
     * Tính tổng tiền
     */
    public function tinhTongTien($san_pham_gio_hang)
    {
        $tong = 0;
        foreach ($san_pham_gio_hang as $sp) {
            $tong += $sp['gia'] * $sp['so_luong'];
        }
        return $tong;
    }
}
