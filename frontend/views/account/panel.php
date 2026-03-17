<?php
/**
 * Panel khách hàng - Trang tổng quan tài khoản
 * Biến: $nguoi_dung, $don_hang_gan_day, $thong_ke
 */
?>

<div class="max-w-6xl mx-auto px-4 py-8 animate-fade-in">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Tài khoản của tôi</span>
    </nav>

    <!-- Welcome banner -->
    <div class="bg-gradient-to-r from-primary to-blue-700 rounded-2xl p-6 md:p-8 mb-8 text-white relative overflow-hidden">
        <div class="absolute right-0 top-0 w-64 h-64 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute right-20 bottom-0 w-40 h-40 bg-white/5 rounded-full translate-y-1/2"></div>
        <div class="relative z-10 flex items-center gap-5">
            <div class="w-16 h-16 md:w-20 md:h-20 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                <i class="fas fa-user text-3xl md:text-4xl"></i>
            </div>
            <div>
                <h1 class="text-2xl md:text-3xl font-bold mb-1">Xin chào, <?= htmlspecialchars($nguoi_dung['ho_ten']) ?>!</h1>
                <p class="text-blue-200 text-sm"><?= htmlspecialchars($nguoi_dung['email']) ?></p>
            </div>
        </div>
    </div>

    <!-- Thống kê nhanh -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8" data-scroll-children>
        <div class="bg-white rounded-xl shadow-sm border p-5 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-box text-lg"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800"><?= $thong_ke['tong_don'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Tổng đơn hàng</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-yellow-50 text-yellow-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-lg"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800"><?= $thong_ke['cho_xu_ly'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Chờ xử lý</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-truck text-lg"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800"><?= $thong_ke['dang_giao'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Đang giao</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 hover-lift">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-green-50 text-green-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-check-double text-lg"></i>
                </div>
                <div>
                    <p class="text-2xl font-bold text-gray-800"><?= $thong_ke['da_giao'] ?? 0 ?></p>
                    <p class="text-xs text-gray-500">Đã giao</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-5 hover-lift col-span-2 md:col-span-1">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 bg-emerald-50 text-emerald-600 rounded-lg flex items-center justify-center">
                    <i class="fas fa-wallet text-lg"></i>
                </div>
                <div>
                    <p class="text-xl font-bold text-emerald-600"><?= dinhDangTien($thong_ke['tong_chi'] ?? 0) ?></p>
                    <p class="text-xs text-gray-500">Tổng đã chi</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Cột trái: Menu tài khoản -->
        <div class="md:col-span-1 space-y-4">
            <!-- Thông tin cá nhân -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-5 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">
                        <i class="fas fa-user-circle mr-2 text-primary"></i>Thông tin cá nhân
                    </h3>
                </div>
                <div class="p-5 space-y-3 text-sm">
                    <div class="flex items-center gap-3">
                        <i class="fas fa-user w-4 text-gray-400 text-center"></i>
                        <span class="text-gray-600"><?= htmlspecialchars($nguoi_dung['ho_ten']) ?></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-envelope w-4 text-gray-400 text-center"></i>
                        <span class="text-gray-600"><?= htmlspecialchars($nguoi_dung['email']) ?></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-phone w-4 text-gray-400 text-center"></i>
                        <span class="text-gray-600"><?= htmlspecialchars($nguoi_dung['dien_thoai'] ?? 'Chưa cập nhật') ?></span>
                    </div>
                    <div class="flex items-center gap-3">
                        <i class="fas fa-map-marker-alt w-4 text-gray-400 text-center"></i>
                        <span class="text-gray-600 line-clamp-2"><?= htmlspecialchars($nguoi_dung['dia_chi'] ?? 'Chưa cập nhật') ?></span>
                    </div>
                </div>
                <div class="px-5 pb-5">
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=thong-tin"
                       class="block w-full text-center text-sm bg-gray-100 text-gray-700 py-2 rounded-lg hover:bg-gray-200 transition font-medium">
                        <i class="fas fa-edit mr-1"></i> Chỉnh sửa
                    </a>
                </div>
            </div>

            <!-- Menu nhanh -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-5 py-4 border-b bg-gray-50">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">
                        <i class="fas fa-th-large mr-2 text-primary"></i>Menu
                    </h3>
                </div>
                <nav class="divide-y">
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tai-khoan" class="flex items-center gap-3 px-5 py-3 text-sm text-primary bg-blue-50 font-medium">
                        <i class="fas fa-tachometer-alt w-5 text-center"></i> Tổng quan
                    </a>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=lich-su-don-hang" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-box w-5 text-center"></i> Đơn hàng của tôi
                    </a>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=thong-tin" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-user-edit w-5 text-center"></i> Thông tin cá nhân
                    </a>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=doi-mat-khau" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-key w-5 text-center"></i> Đổi mật khẩu
                    </a>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=gio-hang" class="flex items-center gap-3 px-5 py-3 text-sm text-gray-700 hover:bg-gray-50 transition">
                        <i class="fas fa-shopping-cart w-5 text-center"></i> Giỏ hàng
                    </a>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-xuat" class="flex items-center gap-3 px-5 py-3 text-sm text-red-600 hover:bg-red-50 transition">
                        <i class="fas fa-sign-out-alt w-5 text-center"></i> Đăng xuất
                    </a>
                </nav>
            </div>
        </div>

        <!-- Cột phải: Đơn hàng gần đây -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-5 py-4 border-b bg-gray-50 flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 text-sm uppercase tracking-wide">
                        <i class="fas fa-history mr-2 text-primary"></i>Đơn hàng gần đây
                    </h3>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=lich-su-don-hang" class="text-xs text-primary hover:underline">
                        Xem tất cả <i class="fas fa-chevron-right"></i>
                    </a>
                </div>

                <?php if (!empty($don_hang_gan_day)): ?>
                <div class="divide-y">
                    <?php foreach ($don_hang_gan_day as $dh): ?>
                    <div class="px-5 py-4 hover:bg-gray-50 transition">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <span class="font-semibold text-gray-800 text-sm">#<?= $dh['ma_don'] ?></span>
                                <span class="text-xs text-gray-400"><?= date('d/m/Y H:i', strtotime($dh['ngay_tao'])) ?></span>
                            </div>
                            <?= layNhanTrangThaiDon($dh['trang_thai']) ?>
                        </div>
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-500">
                                <?= layNhanThanhToan($dh['phuong_thuc_thanh_toan']) ?>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="font-bold text-primary"><?= dinhDangTien($dh['tong_tien']) ?></span>
                                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chi-tiet-don-hang&ma=<?= $dh['ma_don_hang'] ?>"
                                   class="text-xs text-primary hover:underline">
                                    Chi tiết <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <div class="p-10 text-center">
                    <i class="fas fa-box-open text-gray-300 text-4xl mb-4"></i>
                    <p class="text-gray-500 mb-4">Bạn chưa có đơn hàng nào.</p>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
                       class="inline-block bg-primary text-white px-5 py-2 rounded-lg text-sm hover:bg-blue-700 transition">
                        <i class="fas fa-shopping-bag mr-1"></i> Mua sắm ngay
                    </a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Hành động nhanh -->
            <div class="grid grid-cols-2 gap-4 mt-6">
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
                   class="bg-white rounded-xl shadow-sm border p-5 flex items-center gap-4 hover-lift group">
                    <div class="w-12 h-12 bg-blue-50 text-primary rounded-lg flex items-center justify-center group-hover:bg-primary group-hover:text-white transition">
                        <i class="fas fa-store text-xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Mua sắm</p>
                        <p class="text-xs text-gray-500">Khám phá sản phẩm</p>
                    </div>
                </a>
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=gio-hang"
                   class="bg-white rounded-xl shadow-sm border p-5 flex items-center gap-4 hover-lift group">
                    <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-lg flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition">
                        <i class="fas fa-shopping-cart text-xl"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800 text-sm">Giỏ hàng</p>
                        <p class="text-xs text-gray-500"><?= soLuongGioHang() ?> sản phẩm</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
