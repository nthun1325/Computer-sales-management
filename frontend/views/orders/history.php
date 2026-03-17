<?php
/**
 * Lịch sử đơn hàng
 * Biến: $don_hang
 */
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Đơn hàng của tôi</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-800 mb-6" data-scroll="fade-up">Đơn hàng của tôi</h1>

    <?php if (!empty($danh_sach_don)): ?>
    <div class="space-y-4" data-scroll-children>
        <?php foreach ($danh_sach_don as $dh): ?>
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 bg-gray-50 border-b">
                <div class="flex items-center gap-4">
                    <span class="text-sm font-semibold text-gray-800">Đơn hàng #<?= $dh['ma_don'] ?></span>
                    <span class="text-xs text-gray-500"><?= date('d/m/Y H:i', strtotime($dh['ngay_tao'])) ?></span>
                </div>
                <?= layNhanTrangThaiDon($dh['trang_thai']) ?>
            </div>
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="text-sm text-gray-600">
                    <span>Thanh toán: <strong><?= layNhanThanhToan($dh['phuong_thuc_thanh_toan']) ?></strong></span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="font-bold text-primary text-lg"><?= dinhDangTien($dh['tong_tien']) ?></span>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chi-tiet-don-hang&ma=<?= $dh['ma_don_hang'] ?>"
                       class="text-sm text-primary hover:underline">
                        Chi tiết <i class="fas fa-chevron-right text-xs"></i>
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
        <i class="fas fa-box-open text-gray-300 text-5xl mb-4"></i>
        <p class="text-gray-500 mb-4">Bạn chưa có đơn hàng nào.</p>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
           class="inline-block bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Mua sắm ngay
        </a>
    </div>
    <?php endif; ?>
</div>
