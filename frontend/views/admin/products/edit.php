<?php
/**
 * Sửa sản phẩm - Modern
 * Biến: $san_pham, $danh_muc, $thuong_hieu, $loi
 */
?>

<!-- Breadcrumb -->
<div class="flex items-center gap-2 text-sm text-slate-400 mb-5">
    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=san-pham" class="hover:text-primary transition">Sản phẩm</a>
    <i class="fas fa-chevron-right text-[10px] text-slate-300"></i>
    <span class="text-slate-700 font-medium">Chỉnh sửa</span>
</div>

<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-xl font-bold text-slate-800">Chỉnh sửa sản phẩm</h1>
        <p class="text-sm text-slate-400 mt-0.5">#<?= $san_pham['ma_san_pham'] ?> · <?= $san_pham['ten_san_pham'] ?></p>
    </div>
</div>

<?php if (!empty($loi)): ?>
<div class="bg-red-50 text-red-600 text-sm px-5 py-3.5 rounded-xl mb-5 border border-red-100 flex items-center gap-2">
    <i class="fas fa-circle-exclamation"></i> <?= $loi ?>
</div>
<?php endif; ?>

<form method="POST" action="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=sua-san-pham&ma=<?= $san_pham['ma_san_pham'] ?>" enctype="multipart/form-data">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-1">Thông tin cơ bản</h3>
                <p class="text-xs text-slate-400 mb-5">Tên và mô tả sản phẩm</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Tên sản phẩm <span class="text-red-400">*</span></label>
                        <input type="text" name="ten_san_pham" required value="<?= $san_pham['ten_san_pham'] ?>"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Mô tả</label>
                        <textarea name="mo_ta" rows="5"
                                  class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm"><?= $san_pham['mo_ta'] ?></textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-1">Giá & Kho hàng</h3>
                <p class="text-xs text-slate-400 mb-5">Thiết lập giá bán và số lượng</p>
                <div class="grid md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Giá gốc (₫) <span class="text-red-400">*</span></label>
                        <input type="number" name="gia" required value="<?= $san_pham['gia'] ?>"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Giá khuyến mãi (₫)</label>
                        <input type="number" name="gia_khuyen_mai" value="<?= $san_pham['gia_khuyen_mai'] ?>"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Số lượng <span class="text-red-400">*</span></label>
                        <input type="number" name="so_luong" required value="<?= $san_pham['so_luong'] ?>"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-1">Phân loại</h3>
                <p class="text-xs text-slate-400 mb-5">Danh mục và thương hiệu</p>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Danh mục</label>
                        <select name="ma_danh_muc"
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                            <option value="">-- Chọn danh mục --</option>
                            <?php foreach ($danh_muc as $dm): ?>
                                <option value="<?= $dm['ma_danh_muc'] ?>" <?= ($_POST['ma_danh_muc'] ?? $san_pham['ma_danh_muc']) == $dm['ma_danh_muc'] ? 'selected' : '' ?>>
                                    <?= $dm['ten_danh_muc'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-600 mb-1.5">Thương hiệu</label>
                        <select name="ma_thuong_hieu"
                                class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition text-sm">
                            <option value="">-- Chọn thương hiệu --</option>
                            <?php foreach ($thuong_hieu as $th): ?>
                                <option value="<?= $th['ma_thuong_hieu'] ?>" <?= ($_POST['ma_thuong_hieu'] ?? $san_pham['ma_thuong_hieu']) == $th['ma_thuong_hieu'] ? 'selected' : '' ?>>
                                    <?= $th['ten_thuong_hieu'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-4">Hình ảnh</h3>
                <?php if (!empty($san_pham['hinh_anh'])): ?>
                <div class="mb-3 rounded-xl overflow-hidden bg-slate-100">
                    <img src="<?= UPLOAD_URL ?>/san_pham/<?= $san_pham['hinh_anh'] ?>" alt="" class="w-full h-40 object-cover">
                </div>
                <?php endif; ?>
                <div class="border-2 border-dashed border-slate-200 rounded-xl p-4 text-center hover:border-primary/50 transition bg-slate-50">
                    <p class="text-sm text-slate-500 mb-2">Đổi ảnh mới</p>
                    <input type="file" name="hinh_anh" accept="image/*" class="text-xs text-slate-400">
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/60 shadow-sm p-6">
                <h3 class="font-bold text-slate-800 mb-4">Tùy chọn</h3>
                <div class="space-y-3">
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="noi_bat" value="1" class="w-4 h-4 rounded text-primary border-slate-300 focus:ring-primary/30"
                               <?= $san_pham['noi_bat'] ? 'checked' : '' ?>>
                        <span class="text-sm text-slate-600">Sản phẩm nổi bật</span>
                    </label>
                    <label class="flex items-center gap-3 cursor-pointer">
                        <input type="checkbox" name="trang_thai" value="1" class="w-4 h-4 rounded text-primary border-slate-300 focus:ring-primary/30"
                               <?= $san_pham['trang_thai'] ? 'checked' : '' ?>>
                        <span class="text-sm text-slate-600">Hiển thị trên cửa hàng</span>
                    </label>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white py-3 rounded-xl font-semibold transition shadow-sm shadow-primary/25 flex items-center justify-center gap-2">
                <i class="fas fa-check"></i> Cập nhật sản phẩm
            </button>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=san-pham" class="block w-full text-center text-sm text-slate-400 hover:text-slate-600 transition py-2">
                Hủy và quay lại
            </a>
        </div>
    </div>
</form>
