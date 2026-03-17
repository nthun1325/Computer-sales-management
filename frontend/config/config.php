<?php
/**
 * Cấu hình Frontend
 */

// API Backend URL
define('API_URL', 'http://localhost:3000/api');

// URL phục vụ file upload (backend)
define('UPLOAD_URL', 'http://localhost:3000/uploads');

// Thông tin trang
define('TEN_TRANG', 'Computer Store');
define('DUONG_DAN_TRANG', '/frontend');

// Thư mục
define('THU_MUC_GOC', dirname(__DIR__));
define('THU_MUC_GIAO_DIEN', THU_MUC_GOC . '/views');
define('THU_MUC_DIEU_KHIEN', THU_MUC_GOC . '/controllers');
define('THU_MUC_TRO_GIUP', THU_MUC_GOC . '/helpers');

// Nạp helpers
require_once THU_MUC_TRO_GIUP . '/api_client.php';
require_once THU_MUC_TRO_GIUP . '/functions.php';
