<?php
/**
 * Chatbot API - Tìm kiếm sản phẩm cho AI chatbot
 * Endpoint: /frontend/api/chatbot.php?q=keyword
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/config.php';

$tu_khoa = trim($_GET['q'] ?? '');
$trang = intval($_GET['trang'] ?? 1);
$gioi_han = intval($_GET['limit'] ?? 5);

if (empty($tu_khoa)) {
    // Không có từ khoá -> lấy sản phẩm nổi bật
    $ket_qua = ApiClient::get('/san-pham/noi-bat');
} else {
    // Tìm kiếm theo từ khoá
    $ket_qua = ApiClient::get('/san-pham', [
        'tu_khoa' => $tu_khoa,
        'trang' => $trang,
        'gioi_han' => $gioi_han
    ]);
}

if ($ket_qua && isset($ket_qua['data'])) {
    $san_phams = $ket_qua['data'];
    // Nếu data là object chứa mảng san_pham
    if (isset($san_phams['san_pham'])) {
        $san_phams = $san_phams['san_pham'];
    }
    // Giới hạn số lượng
    $san_phams = array_slice($san_phams, 0, $gioi_han);
    
    $ket_qua_tra_ve = [];
    foreach ($san_phams as $sp) {
        $ket_qua_tra_ve[] = [
            'ma' => $sp['ma_san_pham'] ?? $sp['_id'] ?? '',
            'ten' => $sp['ten_san_pham'] ?? '',
            'gia' => $sp['gia_khuyen_mai'] ?? $sp['gia'] ?? 0,
            'gia_goc' => $sp['gia'] ?? 0,
            'hinh' => !empty($sp['hinh_anh']) ? UPLOAD_URL . '/san_pham/' . $sp['hinh_anh'] : '',
            'slug' => $sp['slug'] ?? '',
            'ton_kho' => $sp['so_luong'] ?? 0,
        ];
    }

    echo json_encode([
        'thanh_cong' => true,
        'san_pham' => $ket_qua_tra_ve,
        'tong' => count($ket_qua_tra_ve)
    ], JSON_UNESCAPED_UNICODE);
} else {
    echo json_encode([
        'thanh_cong' => false,
        'san_pham' => [],
        'tong' => 0
    ], JSON_UNESCAPED_UNICODE);
}
