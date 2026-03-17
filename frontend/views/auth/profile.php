<?php
/**
 * Thông tin cá nhân
 * Biến: $nguoi_dung, $loi, $thanh_cong
 */
?>

<div class="max-w-2xl mx-auto px-4 py-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Thông tin cá nhân</span>
    </nav>

    <div class="bg-white rounded-xl shadow-sm border p-6" data-scroll="fade-up">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Thông tin cá nhân</h1>

        <?php if (!empty($loi)): ?>
        <div class="bg-red-50 text-red-600 text-sm px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-exclamation-circle mr-1"></i> <?= $loi ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= DUONG_DAN_TRANG ?>/index.php?trang=thong-tin" class="space-y-4">
            <input type="hidden" name="hanh_dong" value="cap_nhat_thong_tin">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Họ và tên</label>
                    <input type="text" name="ho_ten" value="<?= $nguoi_dung['ho_ten'] ?>" required
                           class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" value="<?= $nguoi_dung['email'] ?>" disabled
                           class="w-full px-4 py-2.5 border rounded-lg bg-gray-50 text-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                    <input type="tel" name="dien_thoai" value="<?= $nguoi_dung['dien_thoai'] ?>"
                           class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Địa chỉ</label>
                <textarea name="dia_chi" rows="2"
                          class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary"><?= $nguoi_dung['dia_chi'] ?? '' ?></textarea>
            </div>
            <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
                Cập nhật thông tin
            </button>
        </form>
    </div>

</div>
