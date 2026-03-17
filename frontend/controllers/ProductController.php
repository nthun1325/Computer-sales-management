<?php
/**
 * Controller Sản phẩm - Gọi API
 */
class ProductController
{
    /**
     * Danh sách sản phẩm
     */
    public function danhSach()
    {
        $params = [];
        if (!empty($_GET['danh_muc'])) $params['danh_muc'] = $_GET['danh_muc'];
        if (!empty($_GET['thuong_hieu'])) $params['thuong_hieu'] = $_GET['thuong_hieu'];
        if (!empty($_GET['gia_tu'])) $params['gia_tu'] = $_GET['gia_tu'];
        if (!empty($_GET['gia_den'])) $params['gia_den'] = $_GET['gia_den'];
        if (!empty($_GET['sap_xep'])) $params['sap_xep'] = $_GET['sap_xep'];
        if (!empty($_GET['so_trang'])) $params['trang'] = $_GET['so_trang'];

        $result = ApiClient::get('/san-pham', $params);

        $san_pham = $result['san_pham'] ?? [];
        $tong_trang = $result['phan_trang']['tong_trang'] ?? 1;
        $trang_hien_tai = $result['phan_trang']['trang_hien_tai'] ?? 1;

        // Lấy danh mục và thương hiệu cho bộ lọc
        $dmResult = ApiClient::get('/danh-muc');
        $danh_muc = $dmResult['data'] ?? [];

        $thResult = ApiClient::get('/thuong-hieu');
        $thuong_hieu = $thResult['data'] ?? [];

        $danh_muc_chon = $_GET['danh_muc'] ?? '';
        $thuong_hieu_chon = $_GET['thuong_hieu'] ?? '';

        require THU_MUC_GIAO_DIEN . '/products/list.php';
    }

    /**
     * Chi tiết sản phẩm
     */
    public function chiTiet()
    {
        $duong_dan = $_GET['duong_dan'] ?? '';
        if (empty($duong_dan)) {
            require THU_MUC_GIAO_DIEN . '/errors/404.php';
            return;
        }

        $result = ApiClient::get('/san-pham/' . urlencode($duong_dan));

        if (!$result['success']) {
            require THU_MUC_GIAO_DIEN . '/errors/404.php';
            return;
        }

        $san_pham = $result['san_pham'] ?? [];
        $san_pham_lien_quan = $result['lien_quan'] ?? [];

        require THU_MUC_GIAO_DIEN . '/products/detail.php';
    }

    /**
     * Tìm kiếm
     */
    public function timKiem()
    {
        $tu_khoa = $_GET['tu_khoa'] ?? '';
        $params = ['tu_khoa' => $tu_khoa];
        if (!empty($_GET['so_trang'])) $params['trang'] = $_GET['so_trang'];

        $result = ApiClient::get('/san-pham', $params);

        $san_pham = $result['san_pham'] ?? [];
        $tong_trang = $result['phan_trang']['tong_trang'] ?? 1;
        $trang_hien_tai = $result['phan_trang']['trang_hien_tai'] ?? 1;

        require THU_MUC_GIAO_DIEN . '/products/search.php';
    }
}
