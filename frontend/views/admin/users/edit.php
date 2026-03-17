<?php
/**
 * Sửa người dùng - Modern
 * Biến: $nguoi_dung, $loi
 */
?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Sửa người dùng</h1>
        <p class="text-sm text-slate-400 mt-0.5">Chỉnh sửa thông tin tài khoản</p>
    </div>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=nguoi-dung" class="text-sm text-slate-400 hover:text-primary transition flex items-center gap-1.5">
        <i class="fas fa-arrow-left text-xs"></i> Quay lại
    </a>
</div>

<?php if (!empty($loi)): ?>
<div class="bg-red-50 border border-red-100 text-red-600 px-5 py-3.5 rounded-xl mb-5 text-sm">
    <ul class="list-disc list-inside space-y-0.5">
        <?php if (is_array($loi)): ?>
            <?php foreach ($loi as $l): ?>
                <li><?= htmlspecialchars($l) ?></li>
            <?php endforeach; ?>
        <?php else: ?>
            <li><?= htmlspecialchars($loi) ?></li>
        <?php endif; ?>
    </ul>
</div>
<?php endif; ?>

<div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6 max-w-2xl">
    <!-- User avatar header -->
    <div class="flex items-center gap-4 mb-6 pb-5 border-b border-slate-100">
        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white text-xl font-bold shadow-lg shadow-primary/20">
            <?= mb_strtoupper(mb_substr($nguoi_dung['ho_ten'], 0, 1)) ?>
        </div>
        <div>
            <h2 class="font-bold text-lg text-slate-800"><?= htmlspecialchars($nguoi_dung['ho_ten']) ?></h2>
            <p class="text-sm text-slate-400">ID: #<?= $nguoi_dung['ma_nguoi_dung'] ?> · Tham gia: <?= date('d/m/Y', strtotime($nguoi_dung['ngay_tao'])) ?></p>
        </div>
    </div>

    <form method="post" class="space-y-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Họ tên <span class="text-red-400">*</span></label>
                <input type="text" name="ho_ten" required value="<?= htmlspecialchars($_POST['ho_ten'] ?? $nguoi_dung['ho_ten']) ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Email <span class="text-red-400">*</span></label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? $nguoi_dung['email']) ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Điện thoại</label>
                <input type="text" name="dien_thoai" value="<?= htmlspecialchars($_POST['dien_thoai'] ?? $nguoi_dung['dien_thoai'] ?? '') ?>"
                       class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1.5">Vai trò</label>
                <select name="vai_tro" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm"
                        <?= $nguoi_dung['ma_nguoi_dung'] == ($_SESSION['ma_nguoi_dung'] ?? 0) ? 'disabled' : '' ?>>
                    <option value="khach_hang" <?= ($_POST['vai_tro'] ?? $nguoi_dung['vai_tro']) === 'khach_hang' ? 'selected' : '' ?>>Khách hàng</option>
                    <option value="quan_tri" <?= ($_POST['vai_tro'] ?? $nguoi_dung['vai_tro']) === 'quan_tri' ? 'selected' : '' ?>>Quản trị viên</option>
                </select>
                <?php if ($nguoi_dung['ma_nguoi_dung'] == ($_SESSION['ma_nguoi_dung'] ?? 0)): ?>
                    <input type="hidden" name="vai_tro" value="<?= $nguoi_dung['vai_tro'] ?>">
                    <p class="text-[11px] text-slate-400 mt-1.5">Không thể thay đổi vai trò của chính mình</p>
                <?php endif; ?>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-600 mb-1.5">Mật khẩu mới</label>
            <input type="password" name="mat_khau" minlength="6" placeholder="Để trống nếu không đổi mật khẩu"
                   class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
            <p class="text-[11px] text-slate-400 mt-1.5">Tối thiểu 6 ký tự. Bỏ trống nếu không muốn thay đổi.</p>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-600 mb-1.5">Địa chỉ</label>
            <textarea name="dia_chi" rows="3"
                      class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm"><?= htmlspecialchars($_POST['dia_chi'] ?? $nguoi_dung['dia_chi'] ?? '') ?></textarea>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-xl font-semibold flex items-center gap-2 transition shadow-sm shadow-primary/25 text-sm">
                <i class="fas fa-check"></i> Lưu thay đổi
            </button>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=nguoi-dung" class="bg-slate-100 hover:bg-slate-200 text-slate-600 px-6 py-2.5 rounded-xl font-semibold transition text-sm">
                Hủy
            </a>
            <?php if ($nguoi_dung['ma_nguoi_dung'] != ($_SESSION['ma_nguoi_dung'] ?? 0)): ?>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=xoa-nguoi-dung&ma=<?= $nguoi_dung['ma_nguoi_dung'] ?>"
               onclick="return confirm('Bạn có chắc muốn xóa người dùng này?')"
               class="ml-auto text-red-500 hover:text-red-600 text-sm font-medium flex items-center gap-1.5 transition">
                <i class="fas fa-trash-can text-xs"></i> Xóa người dùng
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>
