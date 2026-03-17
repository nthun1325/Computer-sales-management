<?php
/**
 * ==========================================================
 * TRANG THANH TOÁN ĐƠN HÀNG (checkout.php)
 * ==========================================================
 * 
 * MỤC ĐÍCH:
 *   Hiển thị form thanh toán để người dùng nhập thông tin giao hàng,
 *   chọn phương thức thanh toán (COD / Chuyển khoản / MoMo),
 *   xem tóm tắt đơn hàng và xác nhận đặt hàng.
 *
 * CÁC BIẾN ĐƯỢC TRUYỀN TỪ CONTROLLER (OrderController::thanhToan):
 *   $san_pham_gio_hang  - Mảng sản phẩm trong giỏ hàng, mỗi phần tử gồm:
 *                         [ma_san_pham, ten_san_pham, hinh_anh, so_luong, gia]
 *   $tong_tien          - Tổng tiền đơn hàng (số nguyên, VND)
 *   $nguoi_dung         - Thông tin người dùng đang đăng nhập từ $_SESSION
 *                         [ho_ten, dien_thoai, dia_chi, ...]
 *   $loi                - Chuỗi thông báo lỗi (null nếu không có lỗi)
 *
 * LUỒNG HOẠT ĐỘNG:
 *   1. Người dùng truy cập ?trang=thanh-toan → Controller kiểm tra đăng nhập,
 *      lấy giỏ hàng, tính tổng tiền → render file này (GET request)
 *   2. Người dùng điền thông tin, chọn phương thức → nhấn "Đặt hàng" (POST)
 *   3. Controller validate dữ liệu → gửi API tạo đơn → redirect lịch sử
 *      hoặc hiển thị lại trang này kèm $loi nếu thất bại
 *
 * CẤU TRÚC GIAO DIỆN (layout grid 3 cột trên desktop):
 *   - Cột trái (2/3): Form thông tin giao hàng + Phương thức thanh toán + QR
 *   - Cột phải (1/3): Tóm tắt đơn hàng (sticky khi scroll)
 */
?>

<!-- ===================== BẮT ĐẦU TRANG THANH TOÁN ===================== -->
<div class="max-w-5xl mx-auto px-4 py-8">

    <!-- ============================================================
         PHẦN 1: BREADCRUMB (Đường dẫn điều hướng)
         Hiển thị: Trang chủ > Giỏ hàng > Thanh toán
         Giúp người dùng biết vị trí hiện tại và quay lại các trang trước
    ============================================================ -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=gio-hang" class="hover:text-primary">Giỏ hàng</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Thanh toán</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-800 mb-6">Thanh toán đơn hàng</h1>

    <!-- ============================================================
         PHẦN 2: HIỂN THỊ LỖI (nếu có)
         Biến $loi được Controller set khi:
           - Thiếu thông tin bắt buộc (ho_ten, dien_thoai, dia_chi)
           - API backend trả về lỗi khi tạo đơn hàng
         Nếu $loi rỗng/null → block này không hiển thị
    ============================================================ -->
    <?php if (!empty($loi)): ?>
    <div class="bg-red-50 text-red-600 text-sm px-4 py-3 rounded-lg mb-4">
        <i class="fas fa-exclamation-circle mr-1"></i> <?= $loi ?>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         PHẦN 3: FORM THANH TOÁN
         method="POST" → Gửi dữ liệu về cùng URL (?trang=thanh-toan)
         Controller xử lý khi $_SERVER['REQUEST_METHOD'] === 'POST'
         Các trường POST gửi đi: ho_ten, dien_thoai, dia_chi, ghi_chu,
                                  phuong_thuc_thanh_toan
    ============================================================ -->
    <form method="POST" action="<?= DUONG_DAN_TRANG ?>/index.php?trang=thanh-toan">
        <div class="grid lg:grid-cols-3 gap-6">

            <!-- ==========================================================
                 CỘT TRÁI (chiếm 2/3 trên desktop)
                 Chứa: Form thông tin giao hàng + Phương thức thanh toán
            ========================================================== -->
            <div class="lg:col-span-2 space-y-6">

                <!-- ======================================================
                     PHẦN 3A: THÔNG TIN GIAO HÀNG
                     - Họ tên, SĐT: bắt buộc (required), auto-fill từ $nguoi_dung
                     - Địa chỉ: bắt buộc, auto-fill từ $nguoi_dung
                     - Ghi chú: tùy chọn
                     
                     LOGIC AUTO-FILL:
                       Dùng toán tử ?? (null coalescing) để lấy giá trị từ
                       session người dùng. Nếu chưa có thông tin → hiển thị rỗng.
                       VD: $nguoi_dung['ho_ten'] ?? '' → nếu có ho_ten thì điền,
                       không thì để trống
                ====================================================== -->
                <div class="bg-white rounded-2xl shadow-lg border p-8" data-scroll="fade-up">
                    <h2 class="font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <span class="inline-block w-10 h-10 bg-blue-100 text-primary rounded-full flex items-center justify-center mr-2">
                            <i class="fas fa-shipping-fast text-xl"></i>
                        </span>
                        Thông tin giao hàng
                    </h2>
                    <div class="space-y-5">
                        <!-- Họ tên + SĐT: 2 cột trên tablet trở lên -->
                        <div class="grid md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Họ và tên *</label>
                                <input type="text" name="ho_ten" required
                                       value="<?= $nguoi_dung['ho_ten'] ?? '' ?>"
                                       class="w-full px-5 py-3 border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition shadow-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">Số điện thoại *</label>
                                <input type="tel" name="dien_thoai" required
                                       value="<?= $nguoi_dung['dien_thoai'] ?? '' ?>"
                                       class="w-full px-5 py-3 border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition shadow-sm">
                            </div>
                        </div>

                        <!-- Địa chỉ giao hàng: bắt buộc -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Địa chỉ giao hàng *</label>
                            <textarea name="dia_chi" rows="2" required
                                      class="w-full px-5 py-3 border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition shadow-sm"><?= $nguoi_dung['dia_chi'] ?? '' ?></textarea>
                        </div>

                        <!-- Ghi chú: không bắt buộc, placeholder hướng dẫn -->
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Ghi chú</label>
                            <textarea name="ghi_chu" rows="2" placeholder="Ghi chú cho đơn hàng (không bắt buộc)"
                                      class="w-full px-5 py-3 border border-blue-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary transition shadow-sm"></textarea>
                        </div>
                    </div>
                </div>

                <!-- ======================================================
                     PHẦN 3B: PHƯƠNG THỨC THANH TOÁN
                     Có 3 lựa chọn (radio button), name="phuong_thuc_thanh_toan":
                     
                     1. "tien_mat" (COD) — mặc định (checked)
                        → Khi chọn: ẩn QR container (onclick ẩn #qrThanhToan)
                     
                     2. "chuyen_khoan" (Chuyển khoản ngân hàng)
                        → Khi chọn: gọi hienQR('chuyen_khoan') → hiện QR bank
                     
                     3. "momo" (Ví MoMo)
                        → Khi chọn: gọi hienQR('momo') → hiện QR MoMo
                     
                     LOGIC XỬ LÝ:
                       Giá trị radio được POST về Controller dưới tên
                       "phuong_thuc_thanh_toan", Controller đọc bằng:
                       $_POST['phuong_thuc_thanh_toan'] ?? 'tien_mat'
                       rồi gửi lên API backend khi tạo đơn hàng.
                ====================================================== -->
                <div class="bg-white rounded-xl shadow-sm border p-6" data-scroll="fade-up">
                    <h2 class="font-bold text-gray-800 mb-4"><i class="fas fa-credit-card mr-2"></i>Phương thức thanh toán</h2>
                    <div class="space-y-3">

                        <!-- Lựa chọn 1: COD (Thanh toán khi nhận hàng) - MẶC ĐỊNH -->
                        <!-- onclick: ẩn container QR vì COD không cần QR -->
                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-primary transition peer-checked:border-primary"
                               onclick="document.getElementById('qrThanhToan').classList.add('hidden')">
                            <input type="radio" name="phuong_thuc_thanh_toan" value="tien_mat" checked class="text-primary">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 bg-green-50 text-green-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-sm">Thanh toán khi nhận hàng (COD)</span>
                                    <p class="text-xs text-gray-500">Thanh toán bằng tiền mặt khi nhận hàng</p>
                                </div>
                            </div>
                        </label>

                        <!-- Lựa chọn 2: Chuyển khoản ngân hàng -->
                        <!-- onclick: gọi hienQR('chuyen_khoan') để hiện mã QR bank -->
                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-primary transition"
                               onclick="hienQR('chuyen_khoan')">
                            <input type="radio" name="phuong_thuc_thanh_toan" value="chuyen_khoan" class="text-primary">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-university"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-sm">Chuyển khoản ngân hàng</span>
                                    <p class="text-xs text-gray-500">Quét mã QR để chuyển khoản</p>
                                </div>
                            </div>
                        </label>

                        <!-- Lựa chọn 3: Ví MoMo -->
                        <!-- onclick: gọi hienQR('momo') để hiện mã QR MoMo -->
                        <label class="flex items-center gap-3 p-3 border rounded-lg cursor-pointer hover:border-primary transition"
                               onclick="hienQR('momo')">
                            <input type="radio" name="phuong_thuc_thanh_toan" value="momo" class="text-primary">
                            <div class="flex items-center gap-3 flex-1">
                                <div class="w-10 h-10 bg-pink-50 text-pink-600 rounded-lg flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-wallet"></i>
                                </div>
                                <div>
                                    <span class="font-medium text-sm">Ví MoMo</span>
                                    <p class="text-xs text-gray-500">Quét mã QR thanh toán qua MoMo</p>
                                </div>
                            </div>
                        </label>
                    </div>

                    <!-- ======================================================
                         PHẦN 3C: VÙNG HIỂN THỊ MÃ QR THANH TOÁN
                         
                         Container #qrThanhToan: mặc định ẩn (class="hidden")
                         Bên trong chứa 2 panel con, chỉ 1 panel hiện tại 1 thời điểm:
                           - #qrChuyenKhoan: QR chuyển khoản ngân hàng
                           - #qrMomo: QR ví MoMo
                         
                         Hàm JS hienQR(loai) xử lý logic hiện/ẩn:
                           1. Hiện container cha #qrThanhToan
                           2. Ẩn cả 2 panel con
                           3. Hiện panel tương ứng với tham số 'loai'
                    ====================================================== -->
                    <div id="qrThanhToan" class="hidden mt-4">

                        <!-- ================================================
                             QR CHUYỂN KHOẢN NGÂN HÀNG (MB Bank)
                             
                             Sử dụng API VietQR (https://img.vietqr.io) để tạo
                             mã QR tự động chứa thông tin chuyển khoản:
                               - Ngân hàng: MB Bank (mã: mbbank)
                               - Số TK: 0345678901
                               - Số tiền: $tong_tien (truyền động từ PHP)
                               - Nội dung CK: "Thanh toan don hang"
                               - Tên TK: COMPUTER STORE
                             
                             Khi người dùng quét QR bằng app ngân hàng,
                             thông tin chuyển khoản sẽ được điền tự động.
                        ================================================ -->
                        <div id="qrChuyenKhoan" class="hidden bg-gradient-to-br from-blue-50 to-white border border-blue-200 rounded-xl p-5">
                            <h3 class="font-bold text-blue-800 text-sm mb-4 flex items-center gap-2">
                                <i class="fas fa-qrcode"></i> Quét mã QR chuyển khoản
                            </h3>
                            <div class="flex flex-col sm:flex-row items-center gap-5">
                                <!-- Ảnh QR: URL VietQR với tham số động ($tong_tien) -->
                                <div class="bg-white p-3 rounded-xl shadow-sm border flex-shrink-0">
                                    <img src="https://img.vietqr.io/image/mbbank-0345678901-compact.png?amount=<?= $tong_tien ?>&addInfo=Thanh+toan+don+hang&accountName=COMPUTER+STORE"
                                         alt="QR Chuyển khoản" class="w-48 h-48 object-contain">
                                </div>
                                <!-- Thông tin chuyển khoản dạng text để người dùng đối chiếu -->
                                <div class="text-sm space-y-2 text-gray-700">
                                    <p class="font-bold text-blue-800 text-base mb-3">Thông tin chuyển khoản</p>
                                    <div class="space-y-1.5">
                                        <p><span class="text-gray-500">Ngân hàng:</span> <strong>MB Bank</strong></p>
                                        <p><span class="text-gray-500">Số tài khoản:</span> <strong>0345678901</strong></p>
                                        <p><span class="text-gray-500">Chủ TK:</span> <strong>COMPUTER STORE</strong></p>
                                        <!-- dinhDangTien(): helper format tiền VND (VD: 15.000.000đ) -->
                                        <p><span class="text-gray-500">Số tiền:</span> <strong class="text-primary text-base"><?= dinhDangTien($tong_tien) ?></strong></p>
                                        <p><span class="text-gray-500">Nội dung:</span> <strong>Thanh toan don hang</strong></p>
                                    </div>
                                    <!-- Lưu ý cho người dùng -->
                                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-yellow-700"><i class="fas fa-info-circle mr-1"></i> Vui lòng chuyển khoản đúng số tiền và nội dung. Đơn hàng sẽ được xác nhận sau khi nhận được thanh toán.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ================================================
                             QR VÍ MOMO
                             
                             Sử dụng 2 API để tạo QR MoMo (có fallback):
                             
                             1. API chính: momosv3.apimienphi.com
                                Tạo QR MoMo trực tiếp với SĐT + số tiền
                             
                             2. Fallback (onerror): api.qrserver.com
                                Nếu API chính lỗi → tạo QR chung chứa deep link
                                momo://app/transfer?receiver=...&amount=...
                                Khi quét sẽ mở app MoMo với thông tin đã điền sẵn
                             
                             Tham số truyền động từ PHP:
                               - SĐT nhận: 0345678901 (hardcode)
                               - Số tiền: $tong_tien
                               - Nội dung: "Thanh toan don hang"
                        ================================================ -->
                        <div id="qrMomo" class="hidden bg-gradient-to-br from-pink-50 to-white border border-pink-200 rounded-xl p-5">
                            <h3 class="font-bold text-pink-700 text-sm mb-4 flex items-center gap-2">
                                <i class="fas fa-qrcode"></i> Quét mã QR MoMo
                            </h3>
                            <div class="flex flex-col sm:flex-row items-center gap-5">
                                <!-- Ảnh QR MoMo: onerror fallback khi API chính không hoạt động -->
                                <div class="bg-white p-3 rounded-xl shadow-sm border flex-shrink-0">
                                    <img src="https://momosv3.apimienphi.com/api/QRCode?phone=0345678901&amount=<?= $tong_tien ?>&note=Thanh+toan+don+hang"
                                         alt="QR MoMo" class="w-48 h-48 object-contain"
                                         onerror="this.src='https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=momo://app/transfer?receiver=0345678901%26amount=<?= $tong_tien ?>%26comment=Thanh+toan+don+hang'">
                                </div>
                                <!-- Thông tin MoMo dạng text -->
                                <div class="text-sm space-y-2 text-gray-700">
                                    <p class="font-bold text-pink-700 text-base mb-3">Thanh toán MoMo</p>
                                    <div class="space-y-1.5">
                                        <p><span class="text-gray-500">Số điện thoại:</span> <strong>0345 678 901</strong></p>
                                        <p><span class="text-gray-500">Tên:</span> <strong>COMPUTER STORE</strong></p>
                                        <p><span class="text-gray-500">Số tiền:</span> <strong class="text-pink-600 text-base"><?= dinhDangTien($tong_tien) ?></strong></p>
                                        <p><span class="text-gray-500">Nội dung:</span> <strong>Thanh toan don hang</strong></p>
                                    </div>
                                    <div class="bg-pink-50 border border-pink-200 rounded-lg p-3 mt-3">
                                        <p class="text-xs text-pink-700"><i class="fas fa-info-circle mr-1"></i> Mở app MoMo, quét mã QR hoặc chuyển tiền đến số điện thoại trên. Đơn hàng sẽ được xác nhận sau khi nhận thanh toán.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- =================== HẾT VÙNG QR =================== -->
                </div>

                <!-- ======================================================
                     PHẦN 3D: JAVASCRIPT XỬ LÝ HIỆN/ẨN MÃ QR
                     
                     Hàm hienQR(loai):
                       Tham số: loai = 'chuyen_khoan' hoặc 'momo'
                     
                       Bước 1: Hiện container cha #qrThanhToan (bỏ class hidden)
                       Bước 2: Ẩn tất cả panel QR con (thêm class hidden)
                       Bước 3: Tuỳ theo 'loai', hiện panel tương ứng
                     
                     Khi chọn COD → onclick trên label COD trực tiếp ẩn
                     container cha #qrThanhToan mà không gọi hàm này
                ====================================================== -->
                <script>
                function hienQR(loai) {
                    // Lấy các phần tử DOM
                    var container = document.getElementById('qrThanhToan'); // Container cha chứa tất cả QR
                    var qrCK = document.getElementById('qrChuyenKhoan');   // Panel QR ngân hàng
                    var qrMM = document.getElementById('qrMomo');           // Panel QR MoMo

                    // Bước 1: Hiện container cha
                    container.classList.remove('hidden');

                    // Bước 2: Ẩn hết tất cả panel QR trước
                    qrCK.classList.add('hidden');
                    qrMM.classList.add('hidden');

                    // Bước 3: Hiện đúng panel được chọn
                    if (loai === 'chuyen_khoan') {
                        qrCK.classList.remove('hidden');  // Hiện QR chuyển khoản
                    } else if (loai === 'momo') {
                        qrMM.classList.remove('hidden');  // Hiện QR MoMo
                    }
                }
                </script>
            </div>
            <!-- ============== HẾT CỘT TRÁI ============== -->

            <!-- ==========================================================
                 CỘT PHẢI (chiếm 1/3 trên desktop): TÓM TẮT ĐƠN HÀNG
                 
                 Đặc điểm:
                   - sticky top-20: Dính cố định khi scroll (Tailwind CSS)
                   - max-h-64 overflow-y-auto: Nếu nhiều SP → scroll nội bộ
                 
                 LOGIC HIỂN THỊ SẢN PHẨM:
                   Lặp qua mảng $san_pham_gio_hang, mỗi sản phẩm hiển thị:
                   - Hình ảnh: Lấy từ UPLOAD_URL/san_pham/{hinh_anh}
                     Nếu không có hình → hiện icon placeholder
                   - Tên SP: truncate (cắt dài) bằng CSS nếu tên quá dài
                   - Số lượng: hiện dạng "x2", "x3"...
                   - Thành tiền: gia × so_luong, format bằng dinhDangTien()
                 
                 TÍNH TIỀN:
                   - Tạm tính: $tong_tien (tổng SP)
                   - Phí vận chuyển: hardcode "Miễn phí"
                   - Tổng cộng: $tong_tien (chưa tính phí ship vì free)
                 
                 NÚT ĐẶT HÀNG:
                   type="submit" → submit toàn bộ <form> ở trên
                   (nằm trong cùng thẻ <form> nên submit được)
            ========================================================== -->
            <div class="lg:col-span-1" data-scroll="fade-left">
                <div class="bg-white rounded-xl shadow-sm border p-6 sticky top-20">
                    <h2 class="font-bold text-gray-800 mb-4">Đơn hàng của bạn</h2>

                    <!-- Danh sách sản phẩm trong giỏ hàng -->
                    <div class="space-y-3 max-h-64 overflow-y-auto mb-4">
                        <?php foreach ($san_pham_gio_hang as $sp): ?>
                        <div class="flex items-center gap-3">
                            <!-- Hình ảnh sản phẩm (12x12 = 48px) -->
                            <div class="w-12 h-12 bg-gray-100 rounded flex-shrink-0 flex items-center justify-center overflow-hidden">
                                <?php if (!empty($sp['hinh_anh'])): ?>
                                    <!-- Lấy ảnh từ backend: UPLOAD_URL = http://localhost:3000/uploads -->
                                    <img src="<?= UPLOAD_URL ?>/san_pham/<?= $sp['hinh_anh'] ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <!-- Không có ảnh → icon placeholder -->
                                    <i class="fas fa-image text-gray-300 text-xs"></i>
                                <?php endif; ?>
                            </div>
                            <!-- Tên SP + số lượng -->
                            <div class="flex-1 min-w-0">
                                <p class="text-sm truncate"><?= $sp['ten_san_pham'] ?></p>
                                <p class="text-xs text-gray-500">x<?= $sp['so_luong'] ?></p>
                            </div>
                            <!-- Thành tiền = đơn giá × số lượng -->
                            <span class="text-sm font-medium"><?= dinhDangTien($sp['gia'] * $sp['so_luong']) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Bảng tổng tiền -->
                    <div class="border-t pt-4 space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tạm tính</span>
                            <span><?= dinhDangTien($tong_tien) ?></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Phí vận chuyển</span>
                            <span class="text-green-600">Miễn phí</span>
                        </div>
                    </div>

                    <!-- Tổng cộng cuối cùng -->
                    <div class="border-t mt-3 pt-3 flex justify-between font-bold text-lg">
                        <span>Tổng cộng</span>
                        <span class="text-primary"><?= dinhDangTien($tong_tien) ?></span>
                    </div>

                    <!-- Nút đặt hàng: submit form POST về Controller -->
                    <button type="submit" class="w-full mt-4 bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                        <i class="fas fa-check mr-1"></i> Đặt hàng
                    </button>
                </div>
            </div>
            <!-- ============== HẾT CỘT PHẢI ============== -->

        </div>
    </form>
    <!-- ============== HẾT FORM THANH TOÁN ============== -->
</div>
<!-- ===================== HẾT TRANG THANH TOÁN ===================== -->
