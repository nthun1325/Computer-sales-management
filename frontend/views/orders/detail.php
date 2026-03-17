<?php
/**
 * Chi tiết đơn hàng
 * Biến: $don_hang, $chi_tiet
 */
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=lich-su-don-hang" class="hover:text-primary">Đơn hàng</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">#<?= $don_hang['ma_don'] ?></span>
    </nav>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Đơn hàng #<?= $don_hang['ma_don'] ?></h1>
        <?= layNhanTrangThaiDon($don_hang['trang_thai']) ?>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6" data-scroll-children>
        <!-- Thông tin giao hàng -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-truck mr-2 text-primary"></i>Thông tin giao hàng</h3>
            <div class="space-y-2 text-sm text-gray-600">
                <p><strong>Người nhận:</strong> <?= $don_hang['ho_ten'] ?></p>
                <p><strong>Điện thoại:</strong> <?= $don_hang['dien_thoai'] ?></p>
                <p><strong>Địa chỉ:</strong> <?= $don_hang['dia_chi'] ?></p>
                <?php if (!empty($don_hang['ghi_chu'])): ?>
                    <p><strong>Ghi chú:</strong> <?= $don_hang['ghi_chu'] ?></p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Thông tin thanh toán -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-credit-card mr-2 text-primary"></i>Thông tin thanh toán</h3>
            <div class="space-y-2 text-sm text-gray-600">
                <p><strong>Phương thức:</strong> <?= layNhanThanhToan($don_hang['phuong_thuc_thanh_toan']) ?></p>
                <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($don_hang['ngay_tao'])) ?></p>
                <p><strong>Tổng tiền:</strong> <span class="text-primary font-bold text-lg"><?= dinhDangTien($don_hang['tong_tien']) ?></span></p>
            </div>
        </div>
    </div>

    <!-- Chi tiết sản phẩm -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden" data-scroll="fade-up">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-gray-800">Chi tiết sản phẩm</h3>
        </div>
        <div class="divide-y">
            <?php foreach ($chi_tiet as $ct): ?>
            <div class="flex items-center gap-4 px-6 py-4">
                <div class="w-16 h-16 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                    <?php if (!empty($ct['hinh_anh'])): ?>
                        <img src="<?= UPLOAD_URL ?>/san_pham/<?= $ct['hinh_anh'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-image text-gray-300"></i>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <p class="font-medium text-gray-800"><?= $ct['ten_san_pham'] ?></p>
                    <p class="text-sm text-gray-500">Đơn giá: <?= dinhDangTien($ct['gia']) ?> × <?= $ct['so_luong'] ?></p>
                </div>
                <span class="font-bold text-gray-800"><?= dinhDangTien($ct['gia'] * $ct['so_luong']) ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="px-6 py-4 bg-gray-50 text-right">
            <span class="font-bold text-lg">Tổng: <span class="text-primary"><?= dinhDangTien($don_hang['tong_tien']) ?></span></span>
        </div>
    </div>

    <div class="mt-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=lich-su-don-hang" class="text-primary hover:underline text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Quay lại danh sách đơn hàng
        </a>
    </div>
</div>
