<?php
/**
 * ==========================================================
 * CONTROLLER ĐƠN HÀNG (OrderController.php)
 * ==========================================================
 * 
 * MỤC ĐÍCH:
 *   Xử lý tất cả logic liên quan đến đơn hàng phía frontend:
 *   thanh toán, xem lịch sử, xem chi tiết đơn hàng.
 *   
 * KIẾN TRÚC:
 *   Controller này KHÔNG truy cập trực tiếp database.
 *   Mọi thao tác đều qua ApiClient gọi REST API đến backend Node.js
 *   (http://localhost:3000/api/don-hang)
 *
 * CÁC PHƯƠNG THỨC:
 *   - thanhToan()  → Hiển thị form checkout + xử lý đặt hàng (GET/POST)
 *   - lichSu()     → Hiển thị danh sách đơn hàng của người dùng
 *   - chiTiet()    → Hiển thị chi tiết 1 đơn hàng cụ thể
 *
 * YÊU CẦU ĐĂNG NHẬP:
 *   Tất cả phương thức đều gọi yeuCauDangNhap() → nếu chưa đăng nhập
 *   sẽ redirect về trang login.
 */
class OrderController
{
    /**
     * ==========================================================
     * PHƯƠNG THỨC: thanhToan()
     * ==========================================================
     * 
     * CHỨC NĂNG: Xử lý trang thanh toán (hiển thị form + đặt hàng)
     * 
     * LUỒNG HOẠT ĐỘNG:
     * 
     * ► GET Request (lần đầu vào trang):
     *   1. Kiểm tra đăng nhập (yeuCauDangNhap)
     *   2. Lấy danh sách sản phẩm từ giỏ hàng (CartController)
     *   3. Tính tổng tiền
     *   4. Kiểm tra giỏ hàng trống → redirect nếu trống
     *   5. Lấy thông tin người dùng từ $_SESSION để auto-fill form
     *   6. Render view checkout.php
     * 
     * ► POST Request (khi nhấn "Đặt hàng"):
     *   1. Lấy lại giỏ hàng + tổng tiền (giống GET)
     *   2. Đọc dữ liệu form: ho_ten, dien_thoai, dia_chi, ghi_chu,
     *      phuong_thuc_thanh_toan
     *   3. Validate: kiểm tra 3 trường bắt buộc
     *   4. Chuẩn bị mảng chi tiết sản phẩm ($chi_tiet)
     *   5. Gọi API POST /don-hang gửi toàn bộ dữ liệu
     *   6. Thành công → xóa giỏ hàng, redirect lịch sử
     *      Thất bại → set $loi, render lại form
     */
    public function thanhToan()
    {
        // Bắt buộc đăng nhập mới được thanh toán
        yeuCauDangNhap();

        // ---- Bước 1: Lấy dữ liệu giỏ hàng ----
        // CartController chứa logic đọc $_SESSION['gio_hang']
        // và gọi API lấy thông tin chi tiết từng sản phẩm
        $cartCtrl = new CartController();
        $san_pham_gio_hang = $cartCtrl->laySanPhamGioHang(); // Mảng SP đầy đủ thông tin
        $tong_tien = $cartCtrl->tinhTongTien($san_pham_gio_hang); // Tổng = sum(gia × so_luong)

        // ---- Bước 2: Kiểm tra giỏ hàng trống ----
        // Nếu không có SP nào → đặt thông báo lỗi + redirect về giỏ hàng
        if (empty($san_pham_gio_hang)) {
            datThongBao('loi', 'Giỏ hàng trống');
            chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=gio-hang');
        }

        // ---- Bước 3: Chuẩn bị biến cho view ----
        // Lấy thông tin user từ session để auto-fill form giao hàng
        $nguoi_dung = $_SESSION['nguoi_dung'] ?? [];
        $loi = null; // Biến lỗi, null = không có lỗi

        // ---- Bước 4: Xử lý POST (khi người dùng submit form) ----
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Đọc + trim dữ liệu từ form
            $ho_ten = trim($_POST['ho_ten'] ?? '');
            $dien_thoai = trim($_POST['dien_thoai'] ?? '');
            $dia_chi = trim($_POST['dia_chi'] ?? '');
            $ghi_chu = trim($_POST['ghi_chu'] ?? '');
            $phuong_thuc = $_POST['phuong_thuc_thanh_toan'] ?? 'tien_mat'; // Mặc định COD

            // ---- Validate dữ liệu ----
            // 3 trường bắt buộc: họ tên, SĐT, địa chỉ
            if (empty($ho_ten) || empty($dien_thoai) || empty($dia_chi)) {
                $loi = 'Vui lòng điền đầy đủ thông tin giao hàng';
            } else {
                // ---- Chuẩn bị mảng chi tiết sản phẩm ----
                // Chuyển đổi giỏ hàng thành format API backend yêu cầu
                // Mỗi item cần: ma_san_pham, ten_san_pham, hinh_anh, so_luong, gia
                // ten_san_pham & hinh_anh: cần gửi vì backend INSERT vào bảng
                // chi_tiet_don_hang (lưu snapshot tên SP tại thời điểm đặt)
                $chi_tiet = [];
                foreach ($san_pham_gio_hang as $ma => $sp) {
                    $chi_tiet[] = [
                        'ma_san_pham' => $sp['ma_san_pham'],   // ID sản phẩm
                        'ten_san_pham' => $sp['ten_san_pham'], // Tên SP (snapshot)
                        'hinh_anh' => $sp['hinh_anh'] ?? null, // Ảnh SP (snapshot)
                        'so_luong' => $sp['so_luong'],         // Số lượng mua
                        'gia' => $sp['gia'],                   // Đơn giá tại thời điểm mua
                    ];
                }

                // ---- Gọi API tạo đơn hàng ----
                // POST /api/don-hang với JWT token để xác thực người dùng
                // Backend sẽ:
                //   1. Tạo bản ghi trong bảng don_hang
                //   2. Tạo các bản ghi trong bảng chi_tiet_don_hang
                //   3. Trừ tồn kho sản phẩm
                $token = ApiClient::getToken(); // Lấy JWT từ $_SESSION
                $result = ApiClient::post('/don-hang', [
                    'ho_ten' => $ho_ten,
                    'dien_thoai' => $dien_thoai,
                    'dia_chi' => $dia_chi,
                    'ghi_chu' => $ghi_chu,
                    'phuong_thuc_thanh_toan' => $phuong_thuc, // 'tien_mat' | 'chuyen_khoan' | 'momo'
                    'san_pham' => $chi_tiet,                  // Mảng chi tiết SP
                ], $token);

                // ---- Xử lý kết quả ----
                if ($result['success']) {
                    // Thành công → xóa giỏ hàng trong session
                    unset($_SESSION['gio_hang']);
                    // Đặt thông báo thành công + redirect sang lịch sử đơn hàng
                    datThongBao('thanh_cong', 'Đặt hàng thành công!');
                    chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=lich-su-don-hang');
                } else {
                    // Thất bại → lấy message lỗi từ API
                    $loi = $result['loi'] ?? 'Đặt hàng thất bại';
                    // Không redirect → tiếp tục render form bên dưới kèm $loi
                }
            }
        }

        // ---- Bước 5: Render view ----
        // Truyền các biến: $san_pham_gio_hang, $tong_tien, $nguoi_dung, $loi
        // (PHP tự thấy các biến local khi require)
        require THU_MUC_GIAO_DIEN . '/orders/checkout.php';
    }

    /**
     * ==========================================================
     * PHƯƠNG THỨC: lichSu()
     * ==========================================================
     * 
     * CHỨC NĂNG: Hiển thị danh sách tất cả đơn hàng của người dùng
     * 
     * LUỒNG:
     *   1. Kiểm tra đăng nhập
     *   2. Gọi GET /api/don-hang (kèm JWT token)
     *      → Backend trả về danh sách đơn hàng của user đó
     *   3. Truyền $danh_sach_don vào view history.php
     */
    public function lichSu()
    {
        yeuCauDangNhap();

        $token = ApiClient::getToken();
        // GET /api/don-hang → backend tự lọc theo user_id từ JWT
        $result = ApiClient::get('/don-hang', [], $token);

        // Lấy mảng đơn hàng, mặc định mảng rỗng nếu API không trả
        $danh_sach_don = $result['data'] ?? [];

        require THU_MUC_GIAO_DIEN . '/orders/history.php';
    }

    /**
     * ==========================================================
     * PHƯƠNG THỨC: chiTiet()
     * ==========================================================
     * 
     * CHỨC NĂNG: Hiển thị chi tiết 1 đơn hàng (thông tin + danh sách SP)
     * 
     * THAM SỐ: $_GET['ma'] — mã đơn hàng cần xem
     * 
     * LUỒNG:
     *   1. Kiểm tra đăng nhập
     *   2. Lấy mã đơn hàng từ URL (?ma=xxx)
     *   3. Nếu không có mã → redirect lịch sử
     *   4. Gọi GET /api/don-hang/{ma} (kèm JWT)
     *   5. Nếu API trả lỗi (đơn không tồn tại / không thuộc user)
     *      → thông báo lỗi + redirect
     *   6. Truyền $don_hang (info đơn) + $chi_tiet (danh sách SP) vào view
     */
    public function chiTiet()
    {
        yeuCauDangNhap();

        // Lấy mã đơn hàng từ query string
        $ma = $_GET['ma'] ?? '';
        if (empty($ma)) {
            // Không có mã → không thể xem chi tiết, quay về lịch sử
            chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=lich-su-don-hang');
        }

        $token = ApiClient::getToken();
        // GET /api/don-hang/123 → backend kiểm tra quyền sở hữu + trả chi tiết
        $result = ApiClient::get('/don-hang/' . $ma, [], $token);

        if (!$result['success']) {
            // Đơn hàng không tồn tại hoặc không thuộc user hiện tại
            datThongBao('loi', 'Không tìm thấy đơn hàng');
            chuyenHuong(DUONG_DAN_TRANG . '/index.php?trang=lich-su-don-hang');
        }

        // Tách dữ liệu trả về:
        // $don_hang: thông tin chung (ngày đặt, trạng thái, tổng tiền, địa chỉ...)
        // $chi_tiet: mảng sản phẩm trong đơn (tên, số lượng, giá, hình...)
        $don_hang = $result['don_hang'] ?? [];
        $chi_tiet = $result['chi_tiet'] ?? [];

        require THU_MUC_GIAO_DIEN . '/orders/detail.php';
    }
}
