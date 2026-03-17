<?php
/**
 * Quản lý sản phẩm - Danh sách (Modern)
 * Biến: $san_pham, $tong_trang, $trang_hien_tai
 */
?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Sản phẩm</h1>
        <p class="text-sm text-slate-400 mt-0.5">Quản lý tất cả sản phẩm trong cửa hàng</p>
    </div>
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-san-pham"
       class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-xl text-sm font-semibold transition flex items-center gap-2 shadow-sm shadow-primary/25">
        <i class="fas fa-plus text-xs"></i> Thêm sản phẩm
    </a>
</div>

<!-- Table -->
<div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm admin-table">
            <thead>
                <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                    <th class="px-6 py-3.5">Sản phẩm</th>
                    <th class="px-6 py-3.5">Danh mục</th>
                    <th class="px-6 py-3.5 text-right">Giá</th>
                    <th class="px-6 py-3.5 text-center">Kho</th>
                    <th class="px-6 py-3.5 text-center">Trạng thái</th>
                    <th class="px-6 py-3.5 text-center">Thao tác</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (!empty($san_pham)): ?>
                    <?php foreach ($san_pham as $sp): ?>
                    <tr>
                        <td class="px-6 py-3.5">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 bg-slate-100 rounded-xl flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    <?php if (!empty($sp['hinh_anh'])): ?>
                                        <img src="<?= UPLOAD_URL ?>/san_pham/<?= $sp['hinh_anh'] ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="fas fa-image text-slate-300 text-sm"></i>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-700 line-clamp-1"><?= $sp['ten_san_pham'] ?></p>
                                    <p class="text-[11px] text-slate-400 mt-0.5">SKU: #<?= $sp['ma_san_pham'] ?></p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-3.5">
                            <span class="text-xs font-medium bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg"><?= $sp['ten_danh_muc'] ?? '—' ?></span>
                        </td>
                        <td class="px-6 py-3.5 text-right">
                            <?php if (!empty($sp['gia_khuyen_mai'])): ?>
                                <span class="font-semibold text-emerald-600"><?= dinhDangTien($sp['gia_khuyen_mai']) ?></span>
                                <br><span class="text-[11px] text-slate-400 line-through"><?= dinhDangTien($sp['gia']) ?></span>
                            <?php else: ?>
                                <span class="font-semibold text-slate-700"><?= dinhDangTien($sp['gia']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <?php if ($sp['so_luong'] > 10): ?>
                                <span class="text-slate-700 font-medium"><?= $sp['so_luong'] ?></span>
                            <?php elseif ($sp['so_luong'] > 0): ?>
                                <span class="text-amber-600 font-medium"><?= $sp['so_luong'] ?></span>
                            <?php else: ?>
                                <span class="text-red-500 font-medium">Hết hàng</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <?php if ($sp['trang_thai']): ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-emerald-50 text-emerald-600">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hiển thị
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-semibold rounded-full bg-slate-100 text-slate-500">
                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Ẩn
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-3.5 text-center">
                            <div class="flex items-center justify-center gap-1">
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=sua-san-pham&ma=<?= $sp['ma_san_pham'] ?>"
                                   class="w-8 h-8 rounded-lg hover:bg-blue-50 text-slate-400 hover:text-blue-500 flex items-center justify-center transition" title="Sửa">
                                    <i class="fas fa-pen-to-square text-xs"></i>
                                </a>
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=xoa-san-pham&ma=<?= $sp['ma_san_pham'] ?>"
                                   class="w-8 h-8 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-500 flex items-center justify-center transition" title="Xóa"
                                   onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                    <i class="fas fa-laptop text-slate-300 text-xl"></i>
                                </div>
                                <p class="text-slate-400 text-sm mb-3">Chưa có sản phẩm nào</p>
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-san-pham" class="text-primary text-sm font-medium hover:underline">
                                    + Thêm sản phẩm đầu tiên
                                </a>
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
                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=san-pham&so_trang=<?= $i ?>"
                   class="w-8 h-8 rounded-lg text-sm flex items-center justify-center font-medium transition <?= $i == $trang_hien_tai ? 'bg-primary text-white shadow-sm' : 'text-slate-500 hover:bg-slate-100' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
