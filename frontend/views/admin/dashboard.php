<?php
/**
 * Bảng điều khiển quản trị - Modern Dashboard
 * Biến: $thong_ke
 */
$doanh_thu_ngay = $thong_ke['doanh_thu_ngay'];
$don_hom_nay = $thong_ke['don_hom_nay'] ?? 0;
?>

<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-primary via-indigo-500 to-purple-600 rounded-2xl p-6 mb-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
    <div class="absolute bottom-0 right-32 w-32 h-32 bg-white/5 rounded-full -mb-10"></div>
    <div class="relative">
        <h1 class="text-2xl font-bold text-white mb-1">Xin chào, <?= $_SESSION['ho_ten'] ?? 'Admin' ?> 👋</h1>
        <p class="text-indigo-200 text-sm">Đây là tổng quan hoạt động cửa hàng hôm nay.</p>
    </div>
</div>

<!-- Thẻ thống kê -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <!-- Doanh thu hôm nay -->
    <div class="admin-card bg-white rounded-2xl p-5 border border-slate-200/60 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-50 flex items-center justify-center">
                <i class="fas fa-wallet text-emerald-500"></i>
            </div>
            <span class="text-xs font-semibold text-emerald-500 bg-emerald-50 px-2 py-0.5 rounded-full">
                <i class="fas fa-arrow-up text-[9px] mr-0.5"></i>Hôm nay
            </span>
        </div>
        <p class="text-2xl font-bold text-slate-800"><?= dinhDangTien(is_array($doanh_thu_ngay) ? ($doanh_thu_ngay['doanh_thu'] ?? 0) : $doanh_thu_ngay) ?></p>
        <p class="text-xs text-slate-400 mt-1">Doanh thu hôm nay<?php if(is_array($doanh_thu_ngay)): ?> · <?= $doanh_thu_ngay['so_don'] ?? 0 ?> đơn<?php endif; ?></p>
    </div>

    <!-- Tổng sản phẩm -->
    <div class="admin-card bg-white rounded-2xl p-5 border border-slate-200/60 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-blue-50 flex items-center justify-center">
                <i class="fas fa-laptop text-blue-500"></i>
            </div>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=san-pham" class="text-xs text-slate-400 hover:text-primary transition">
                Xem <i class="fas fa-arrow-right text-[9px]"></i>
            </a>
        </div>
        <p class="text-2xl font-bold text-slate-800"><?= number_format($thong_ke['tong_san_pham'] ?? 0) ?></p>
        <p class="text-xs text-slate-400 mt-1">Tổng sản phẩm</p>
    </div>

    <!-- Tổng đơn hàng -->
    <div class="admin-card bg-white rounded-2xl p-5 border border-slate-200/60 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-amber-50 flex items-center justify-center">
                <i class="fas fa-bag-shopping text-amber-500"></i>
            </div>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang" class="text-xs text-slate-400 hover:text-primary transition">
                Xem <i class="fas fa-arrow-right text-[9px]"></i>
            </a>
        </div>
        <p class="text-2xl font-bold text-slate-800"><?= number_format($thong_ke['tong_don_hang'] ?? 0) ?></p>
        <p class="text-xs text-slate-400 mt-1">Tổng đơn hàng</p>
    </div>

    <!-- Tổng người dùng -->
    <div class="admin-card bg-white rounded-2xl p-5 border border-slate-200/60 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-violet-50 flex items-center justify-center">
                <i class="fas fa-users text-violet-500"></i>
            </div>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=nguoi-dung" class="text-xs text-slate-400 hover:text-primary transition">
                Xem <i class="fas fa-arrow-right text-[9px]"></i>
            </a>
        </div>
        <p class="text-2xl font-bold text-slate-800"><?= number_format($thong_ke['tong_nguoi_dung'] ?? 0) ?></p>
        <p class="text-xs text-slate-400 mt-1">Tổng người dùng</p>
    </div>
</div>

<!-- Quick Actions -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-san-pham" class="admin-card flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-200/60 shadow-sm group">
        <div class="w-10 h-10 rounded-lg bg-blue-500 flex items-center justify-center group-hover:scale-110 transition">
            <i class="fas fa-plus text-white text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Thêm sản phẩm</p>
            <p class="text-[11px] text-slate-400">Tạo sản phẩm mới</p>
        </div>
    </a>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang" class="admin-card flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-200/60 shadow-sm group">
        <div class="w-10 h-10 rounded-lg bg-amber-500 flex items-center justify-center group-hover:scale-110 transition">
            <i class="fas fa-list-check text-white text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Đơn hàng</p>
            <p class="text-[11px] text-slate-400">Quản lý đơn hàng</p>
        </div>
    </a>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke" class="admin-card flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-200/60 shadow-sm group">
        <div class="w-10 h-10 rounded-lg bg-emerald-500 flex items-center justify-center group-hover:scale-110 transition">
            <i class="fas fa-chart-pie text-white text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Thống kê</p>
            <p class="text-[11px] text-slate-400">Báo cáo doanh thu</p>
        </div>
    </a>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-nguoi-dung" class="admin-card flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-200/60 shadow-sm group">
        <div class="w-10 h-10 rounded-lg bg-violet-500 flex items-center justify-center group-hover:scale-110 transition">
            <i class="fas fa-user-plus text-white text-sm"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-slate-700">Thêm người dùng</p>
            <p class="text-[11px] text-slate-400">Tạo tài khoản mới</p>
        </div>
    </a>
</div>

<!-- Đơn hàng gần đây -->
<div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <div>
            <h2 class="font-bold text-slate-800">Đơn hàng gần đây</h2>
            <p class="text-xs text-slate-400 mt-0.5">Các đơn hàng mới nhất từ khách hàng</p>
        </div>
        <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang" 
           class="text-xs font-semibold text-primary hover:text-primary-dark transition flex items-center gap-1">
            Xem tất cả <i class="fas fa-arrow-right text-[10px]"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm admin-table">
            <thead>
                <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                    <th class="px-6 py-3">Mã đơn</th>
                    <th class="px-6 py-3">Khách hàng</th>
                    <th class="px-6 py-3">Tổng tiền</th>
                    <th class="px-6 py-3">Trạng thái</th>
                    <th class="px-6 py-3">Ngày đặt</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!empty($thong_ke['don_hang_moi'])): ?>
                    <?php foreach ($thong_ke['don_hang_moi'] as $dh): ?>
                    <tr>
                        <td class="px-6 py-3.5">
                            <span class="font-semibold text-slate-700">#<?= $dh['ma_don'] ?></span>
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-[10px] font-bold text-slate-500">
                                    <?= mb_strtoupper(mb_substr($dh['ho_ten'], 0, 1)) ?>
                                </div>
                                <span class="text-slate-600"><?= $dh['ho_ten'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 font-semibold text-slate-700"><?= dinhDangTien($dh['tong_tien']) ?></td>
                        <td class="px-6 py-3.5"><?= layNhanTrangThaiDon($dh['trang_thai']) ?></td>
                        <td class="px-6 py-3.5 text-slate-400"><?= date('d/m/Y', strtotime($dh['ngay_tao'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-inbox text-slate-300 text-xl"></i>
                                </div>
                                <p class="text-slate-400 text-sm">Chưa có đơn hàng nào</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
