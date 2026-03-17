<?php
/**
 * Quản lý đơn hàng - Modern
 * Biến: $don_hang, $tong_trang, $trang_hien_tai
 */
?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Đơn hàng</h1>
        <p class="text-sm text-slate-400 mt-0.5">Quản lý và theo dõi tất cả đơn hàng</p>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm admin-table">
            <thead>
                <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-3.5">Mã đơn</th>
                    <th class="px-6 py-3.5">Khách hàng</th>
                    <th class="px-6 py-3.5">SĐT</th>
                    <th class="px-6 py-3.5 text-right">Tổng tiền</th>
                    <th class="px-6 py-3.5 text-center">Thanh toán</th>
                    <th class="px-6 py-3.5 text-center">Trạng thái</th>
                    <th class="px-6 py-3.5">Ngày đặt</th>
                    <th class="px-6 py-3.5 text-center">Chi tiết</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!empty($don_hang)): ?>
                    <?php foreach ($don_hang as $dh): ?>
                    <tr>
                        <td class="px-6 py-3.5">
                            <span class="font-semibold text-slate-700">#<?= $dh['ma_don'] ?></span>
                        </td>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-slate-200 to-slate-300 flex items-center justify-center text-[10px] font-bold text-slate-500 flex-shrink-0">
                                    <?= mb_strtoupper(mb_substr($dh['ho_ten'], 0, 1)) ?>
                                </div>
                                <span class="text-slate-600"><?= $dh['ho_ten'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-3.5 text-slate-400 text-xs"><?= $dh['dien_thoai'] ?></td>
                        <td class="px-6 py-3.5 text-right font-semibold text-slate-700"><?= dinhDangTien($dh['tong_tien']) ?></td>
                        <td class="px-6 py-3.5 text-center">
                            <span class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded-lg"><?= layNhanThanhToan($dh['phuong_thuc_thanh_toan']) ?></span>
                        </td>
                        <td class="px-6 py-3.5 text-center"><?= layNhanTrangThaiDon($dh['trang_thai']) ?></td>
                        <td class="px-6 py-3.5 text-slate-400 text-xs"><?= date('d/m/Y', strtotime($dh['ngay_tao'])) ?></td>
                        <td class="px-6 py-3.5 text-center">
                            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=chi-tiet-don-hang&ma=<?= $dh['ma_don_hang'] ?>"
                               class="w-8 h-8 rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-500 inline-flex items-center justify-center transition" title="Chi tiết">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-bag-shopping text-slate-300 text-xl"></i>
                                </div>
                                <p class="text-slate-400 text-sm">Chưa có đơn hàng nào</p>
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
                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang&so_trang=<?= $i ?>"
                   class="w-8 h-8 rounded-lg text-sm flex items-center justify-center font-medium transition <?= $i == $trang_hien_tai ? 'bg-primary text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
