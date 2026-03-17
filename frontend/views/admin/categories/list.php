<?php
/**
 * Quản lý danh mục - Modern
 * Biến: $danh_muc, $loi
 */
?>

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Danh mục</h1>
        <p class="text-sm text-slate-400 mt-0.5">Quản lý danh mục sản phẩm</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <!-- Form thêm mới -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
            <h3 class="font-bold text-slate-800 mb-1">Thêm danh mục</h3>
            <p class="text-xs text-slate-400 mb-5">Tạo danh mục sản phẩm mới</p>

            <?php if (!empty($loi)): ?>
            <div class="bg-red-50 text-red-600 text-sm px-4 py-3 rounded-xl mb-4 border border-red-100">
                <i class="fas fa-circle-exclamation mr-1"></i> <?= $loi ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=them-danh-muc" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1.5">Tên danh mục *</label>
                    <input type="text" name="ten_danh_muc" required
                           class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-1.5">Mô tả</label>
                    <textarea name="mo_ta" rows="3"
                              class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm"></textarea>
                </div>
                <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-2.5 rounded-xl font-semibold transition text-sm shadow-sm shadow-primary/25">
                    <i class="fas fa-plus mr-1"></i> Thêm danh mục
                </button>
            </form>
        </div>
    </div>

    <!-- Bảng danh sách -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm overflow-hidden">
            <table class="w-full text-sm admin-table">
                <thead>
                    <tr class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider border-b border-slate-100">
                        <th class="px-6 py-3.5">#</th>
                        <th class="px-6 py-3.5">Tên danh mục</th>
                        <th class="px-6 py-3.5">Đường dẫn</th>
                        <th class="px-6 py-3.5 text-center">Số SP</th>
                        <th class="px-6 py-3.5 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php if (!empty($danh_muc)): ?>
                        <?php foreach ($danh_muc as $i => $dm): ?>
                        <tr>
                            <td class="px-6 py-3.5 text-slate-400 text-xs font-medium"><?= $i + 1 ?></td>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-folder text-indigo-400 text-xs"></i>
                                    </div>
                                    <span class="font-semibold text-slate-700"><?= $dm['ten_danh_muc'] ?></span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5">
                                <code class="text-xs bg-slate-100 text-slate-500 px-2 py-0.5 rounded"><?= $dm['duong_dan'] ?></code>
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-600"><?= $dm['so_san_pham'] ?? 0 ?></span>
                            </td>
                            <td class="px-6 py-3.5 text-center">
                                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=xoa-danh-muc&ma=<?= $dm['ma_danh_muc'] ?>"
                                   class="w-8 h-8 rounded-lg hover:bg-red-50 text-slate-400 hover:text-red-500 inline-flex items-center justify-center transition"
                                   onclick="return confirm('Xóa danh mục này?')">
                                    <i class="fas fa-trash-can text-xs"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center mb-3">
                                        <i class="fas fa-folder-open text-slate-300 text-xl"></i>
                                    </div>
                                    <p class="text-slate-400 text-sm">Chưa có danh mục nào</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
