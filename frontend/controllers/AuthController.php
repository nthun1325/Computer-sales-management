<?php
/**
 * Controller Xác thực - Gọi API
 */
class AuthController
{
    /**
     * Đăng nhập
     */
    public function dangNhap()
    {
        // Đã đăng nhập → redirect
        if (daDangNhap()) {
            chuyenHuong(DUONG_DAN_TRANG . '/index.php');
        }

        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $mat_khau = $_POST['mat_khau'] ?? '';

            if (empty($email) || empty($mat_khau)) {
                $loi = 'Vui lòng nhập email và mật khẩu';
            } else {
                $result = ApiClient::post('/xac-thuc/dang-nhap', [
                    'email' => $email,
                    'mat_khau' => $mat_khau,
                ]);

                if ($result['success']) {
                    // Lưu token và thông tin user vào session
                    $_SESSION['jwt_token'] = $result['token'];
                    $_SESSION['nguoi_dung'] = $result['nguoi_dung'];
                    $_SESSION['ho_ten'] = $result['nguoi_dung']['ho_ten'];
                    $_SESSION['ma_nguoi_dung'] = $result['nguoi_dung']['ma_nguoi_dung'];

                    datThongBao('thanh_cong', 'Đăng nhập thành công');
                    chuyenHuong(DUONG_DAN_TRANG . '/index.php');
                } else {
                    $loi = $result['loi'] ?? 'Đăng nhập thất bại';
                }
            }
        }

        require THU_MUC_GIAO_DIEN . '/auth/login.php';
    }

    /**
     * Đăng ký
     */
    public function dangKy()
    {
        if (daDangNhap()) {
            chuyenHuong(DUONG_DAN_TRANG . '/index.php');
        }

        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $ho_ten = trim($_POST['ho_ten'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $dien_thoai = trim($_POST['dien_thoai'] ?? '');
            $mat_khau = $_POST['mat_khau'] ?? '';
            $xac_nhan = $_POST['xac_nhan_mat_khau'] ?? '';

            // Validate
            $errors = [];
            if (empty($ho_ten)) $errors[] = 'Họ tên không được để trống';
            if (empty($email)) $errors[] = 'Email không được để trống';
            if (empty($mat_khau)) $errors[] = 'Mật khẩu không được để trống';
            if (strlen($mat_khau) < 6) $errors[] = 'Mật khẩu tối thiểu 6 ký tự';
            if ($mat_khau !== $xac_nhan) $errors[] = 'Mật khẩu xác nhận không khớp';

            if (!empty($errors)) {
                $loi = $errors;
            } else {
                $result = ApiClient::post('/xac-thuc/dang-ky', [
                    'ho_ten' => $ho_ten,
                    'email' => $email,
                    'dien_thoai' => $dien_thoai,
                    'mat_khau' => $mat_khau,
                ]);

                if ($result['success']) {
                    // Tự động đăng nhập
                    $_SESSION['jwt_token'] = $result['token'];
                    $_SESSION['nguoi_dung'] = $result['nguoi_dung'];
                    $_SESSION['ho_ten'] = $result['nguoi_dung']['ho_ten'];
                    $_SESSION['ma_nguoi_dung'] = $result['nguoi_dung']['ma_nguoi_dung'];

                    datThongBao('thanh_cong', 'Đăng ký thành công');
                    chuyenHuong(DUONG_DAN_TRANG . '/index.php');
                } else {
                    $loi = $result['loi'] ?? 'Đăng ký thất bại';
                }
            }
        }

        require THU_MUC_GIAO_DIEN . '/auth/register.php';
    }

    /**
     * Đăng xuất
     */
    public function dangXuat()
    {
        unset($_SESSION['jwt_token']);
        unset($_SESSION['nguoi_dung']);
        unset($_SESSION['ho_ten']);
        unset($_SESSION['ma_nguoi_dung']);
        unset($_SESSION['gio_hang']);
        unset($_SESSION['danh_muc_menu']);
        unset($_SESSION['danh_muc_menu_time']);

        datThongBao('thanh_cong', 'Đã đăng xuất');
        chuyenHuong(DUONG_DAN_TRANG . '/index.php');
    }

    /**
     * Thông tin cá nhân
     */
    public function thongTinCaNhan()
    {
        yeuCauDangNhap();

        $token = ApiClient::getToken();
        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $hanh_dong = $_POST['hanh_dong'] ?? '';

            if ($hanh_dong === 'cap_nhat_thong_tin') {
                $result = ApiClient::put('/xac-thuc/cap-nhat', [
                    'ho_ten' => trim($_POST['ho_ten'] ?? ''),
                    'dien_thoai' => trim($_POST['dien_thoai'] ?? ''),
                    'dia_chi' => trim($_POST['dia_chi'] ?? ''),
                ], $token);

                if ($result['success']) {
                    // Cập nhật session
                    $_SESSION['nguoi_dung']['ho_ten'] = $_POST['ho_ten'];
                    $_SESSION['nguoi_dung']['dien_thoai'] = $_POST['dien_thoai'];
                    $_SESSION['nguoi_dung']['dia_chi'] = $_POST['dia_chi'];
                    $_SESSION['ho_ten'] = $_POST['ho_ten'];
                    datThongBao('thanh_cong', 'Cập nhật thông tin thành công');
                    chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=thong-tin');
                } else {
                    $loi = $result['loi'] ?? 'Cập nhật thất bại';
                }
            }
        }

        // Lấy thông tin mới nhất từ API
        $profileResult = ApiClient::get('/xac-thuc/thong-tin', [], $token);
        if ($profileResult['success']) {
            // API trả về object user trực tiếp (ho_ten, email, ... ở top-level)
            $nguoi_dung = $profileResult;
            unset($nguoi_dung['success'], $nguoi_dung['http_code']);
            if (empty($nguoi_dung['ho_ten'])) {
                $nguoi_dung = $_SESSION['nguoi_dung'];
            }
        } else {
            $nguoi_dung = $_SESSION['nguoi_dung'];
        }

        require THU_MUC_GIAO_DIEN . '/auth/profile.php';
    }

    /**
     * Đổi mật khẩu
     */
    public function doiMatKhau()
    {
        yeuCauDangNhap();

        $token = ApiClient::getToken();
        $loi = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $mat_khau_cu = $_POST['mat_khau_cu'] ?? '';
            $mat_khau_moi = $_POST['mat_khau_moi'] ?? '';
            $xac_nhan = $_POST['xac_nhan_mat_khau'] ?? '';

            if (empty($mat_khau_cu) || empty($mat_khau_moi)) {
                $loi = 'Vui lòng điền đầy đủ thông tin';
            } elseif (strlen($mat_khau_moi) < 6) {
                $loi = 'Mật khẩu mới tối thiểu 6 ký tự';
            } elseif ($mat_khau_moi !== $xac_nhan) {
                $loi = 'Mật khẩu xác nhận không khớp';
            } else {
                $result = ApiClient::put('/xac-thuc/doi-mat-khau', [
                    'mat_khau_cu' => $mat_khau_cu,
                    'mat_khau_moi' => $mat_khau_moi,
                ], $token);

                if ($result['success']) {
                    datThongBao('thanh_cong', 'Đổi mật khẩu thành công');
                    chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=doi-mat-khau');
                } else {
                    $loi = $result['loi'] ?? 'Đổi mật khẩu thất bại';
                }
            }
        }

        require THU_MUC_GIAO_DIEN . '/auth/change_password.php';
    }

    /**
     * Panel tài khoản khách hàng
     */
    public function panel()
    {
        yeuCauDangNhap();

        $token = ApiClient::getToken();

        // Lấy thông tin người dùng
        $profileResult = ApiClient::get('/xac-thuc/thong-tin', [], $token);
        if ($profileResult['success']) {
            $nguoi_dung = $profileResult;
            unset($nguoi_dung['success'], $nguoi_dung['http_code']);
            if (empty($nguoi_dung['ho_ten'])) {
                $nguoi_dung = $_SESSION['nguoi_dung'];
            }
        } else {
            $nguoi_dung = $_SESSION['nguoi_dung'];
        }

        // Lấy đơn hàng
        $orderResult = ApiClient::get('/don-hang', [], $token);
        $tat_ca_don = $orderResult['data'] ?? [];

        // Lấy 5 đơn gần đây
        $don_hang_gan_day = array_slice($tat_ca_don, 0, 5);

        // Thống kê đơn hàng
        $thong_ke = [
            'tong_don' => count($tat_ca_don),
            'cho_xu_ly' => 0,
            'dang_giao' => 0,
            'da_giao' => 0,
            'tong_chi' => 0,
        ];
        foreach ($tat_ca_don as $dh) {
            $tt = $dh['trang_thai'] ?? '';
            if ($tt === 'cho_xu_ly') $thong_ke['cho_xu_ly']++;
            elseif ($tt === 'dang_giao') $thong_ke['dang_giao']++;
            elseif ($tt === 'da_giao') {
                $thong_ke['da_giao']++;
                $thong_ke['tong_chi'] += floatval($dh['tong_tien'] ?? 0);
            }
        }

        require THU_MUC_GIAO_DIEN . '/account/panel.php';
    }
}
