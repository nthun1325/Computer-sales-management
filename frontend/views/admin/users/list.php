<?php
/**
 * Quản lý người dùng - Modern
 * Biến: $nguoi_dung, $tong_trang, $trang_hien_tai
 */
?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Người dùng</h1>
        <p class="text-sm text-slate-400 mt-0.5">Quản lý tài khoản người dùng hệ thống</p>
    </div>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-nguoi-dung" 
       class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2 shadow-sm shadow-primary/25">
        <i class="fas fa-user-plus text-xs"></i> Thêm người dùng
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm admin-table">
            <thead>
                <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-3.5">Người dùng</th>
                    <th class="px-6 py-3.5">Email</th>
                    <th class="px-6 py-3.5">Điện thoại</th>
                    <th class="px-6 py-3.5 text-center">Vai trò</th>
                    <th class="px-6 py-3.5">Ngày tạo</th>
                    <th class="px-6 py-3.5 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!empty($nguoi_dung)): ?>
                    <?php foreach ($nguoi_dung as $nd): ?>
                    <tr>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br <?= $nd['vai_tro'] === 'quan_tri' ? 'from-primary to-purple-500' : 'from-slate-300 to-slate-400' ?> flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                                    <?= mb_strtoupper(mb_substr($nd['ho_ten'], 0, 1)) ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-700"><?= htmlspecialchars($nd['ho_ten']) ?></p>
                                    <p class="text-[11px] text-slate-400">ID: #<?= $nd['ma_nguoi_dung'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-slate-500 text-xs"><?= htmlspecialchars($nd['email']) ?></td>
                        <td class="px-6 py-3.5 text-slate-500 text-xs"><?= htmlspecialchars($nd['dien_thoai'] ?? '—') ?></td>
                        <td class="px-6 py-3.5 text-center">
                            <?php if ($nd['vai_tro'] === 'quan_tri'): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-primary/10 text-primary">
                                    <i class="fas fa-shield-halved text-[9px]"></i> Admin
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-500">
                                    <i class="fas fa-user text-[9px]"></i> Khách hàng
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-slate-400 text-xs"><?= date('d/m/Y', strtotime($nd['ngay_tao'])) ?></td>
                        <td class="px-6 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=sua-nguoi-dung&ma=<?= $nd['ma_nguoi_dung'] ?>" 
                                   class="w-8 h-8 rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-500 flex items-center justify-center transition" title="Sửa">
                                    <i class="fas fa-pen-to-square text-xs"></i>
                                </a>
                                <?php if ($nd['ma_nguoi_dung'] != ($_SESSION['ma_nguoi_dung'] ?? 0)): ?>
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=xoa-nguoi-dung&ma=<?= $nd['ma_nguoi_dung'] ?>" 
                                   onclick="return confirm('Bạn có chắc muốn xóa người dùng &quot;<?= htmlspecialchars($nd['ho_ten']) ?>&quot;?')" 
                                   class="w-8 h-8 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-500 flex items-center justify-center transition" title="Xóa">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-users text-slate-300 text-xl"></i>
                                </div>
                                <p class="text-slate-400 text-sm">Chưa có người dùng nào</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($tong_trang > 1): ?>
    <div class="flex items-center justify-between px-6 py-4 border-t border-slate-100">
        <span class="text-xs text-slate-400">Trang <?= $trang_hien_tai ?> / <?= $tong_trang ?></span>
        <div class="flex gap-1">
            <?php for ($i = 1; $i <= $tong_trang; $i++): ?>
                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=nguoi-dung&so_trang=<?= $i ?>"
                   class="w-8 h-8 rounded-lg text-sm flex items-center justify-center font-medium transition <?= $i == $trang_hien_tai ? 'bg-primary text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
