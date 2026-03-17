<?php
/**
 * Đổi mật khẩu - Trang riêng
 * Biến: $loi
 */
?>

<div class="max-w-xl mx-auto px-4 py-8 animate-fade-in">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tai-khoan" class="hover:text-primary">Tài khoản</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Đổi mật khẩu</span>
    </nav>

    <div class="bg-white rounded-xl shadow-sm border p-6" data-scroll="fade-up">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 bg-primary/10 text-primary rounded-lg flex items-center justify-center">
                <i class="fas fa-key text-lg"></i>
            </div>
            <h1 class="text-xl font-bold text-gray-800">Đổi mật khẩu</h1>
        </div>

        <?php if (!empty($loi)): ?>
        <div class="bg-red-50 text-red-600 text-sm px-4 py-3 rounded-lg mb-4">
            <i class="fas fa-exclamation-circle mr-1"></i> <?= $loi ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= DUONG_DAN_TRANG ?>/index.php?trang=doi-mat-khau" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu hiện tại</label>
                <input type="password" name="mat_khau_cu" required
                       class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary"
                       placeholder="Nhập mật khẩu hiện tại">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới</label>
                <input type="password" name="mat_khau_moi" required minlength="6"
                       class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary"
                       placeholder="Tối thiểu 6 ký tự">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu mới</label>
                <input type="password" name="xac_nhan_mat_khau" required minlength="6"
                       class="w-full px-4 py-2.5 border rounded-lg focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary"
                       placeholder="Nhập lại mật khẩu mới">
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-primary text-white px-6 py-2.5 rounded-lg font-semibold hover:bg-blue-700 transition">
                    <i class="fas fa-save mr-1"></i> Đổi mật khẩu
                </button>
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tai-khoan" class="text-sm text-gray-500 hover:text-gray-700 transition">
                    Quay lại
                </a>
            </div>
        </form>
    </div>
</div>
