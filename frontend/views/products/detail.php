<?php
/**
 * Chi tiết sản phẩm
 * Biến: $san_pham, $san_pham_lien_quan
 */
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="hover:text-primary">Sản phẩm</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800"><?= $san_pham['ten_san_pham'] ?></span>
    </nav>

    <!-- Chi tiết -->
    <div class="bg-white rounded-xl shadow-sm border p-6" data-scroll="fade-up">
        <div class="grid md:grid-cols-2 gap-8">
            <!-- Hình ảnh -->
            <div class="aspect-square bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                <?php if (!empty($san_pham['hinh_anh'])): ?>
                    <img src="<?= UPLOAD_URL ?>/san_pham/<?= $san_pham['hinh_anh'] ?>"
                         alt="<?= $san_pham['ten_san_pham'] ?>"
                         class="w-full h-full object-cover">
                <?php else: ?>
                    <i class="fas fa-image text-gray-300 text-6xl"></i>
                <?php endif; ?>
            </div>

            <!-- Thông tin -->
            <div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2"><?= $san_pham['ten_san_pham'] ?></h1>

                <div class="flex items-center gap-4 text-sm text-gray-500 mb-4">
                    <span><i class="fas fa-eye"></i> <?= $san_pham['luot_xem'] ?> lượt xem</span>
                    <?php if (!empty($san_pham['ten_thuong_hieu'])): ?>
                        <span>Thương hiệu: <strong class="text-gray-700"><?= $san_pham['ten_thuong_hieu'] ?></strong></span>
                    <?php endif; ?>
                </div>

                <!-- Giá -->
                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <?php if (!empty($san_pham['gia_khuyen_mai']) && $san_pham['gia_khuyen_mai'] > 0): ?>
                        <div class="flex items-baseline gap-3">
                            <span class="text-3xl font-bold text-red-600"><?= dinhDangTien($san_pham['gia_khuyen_mai']) ?></span>
                            <span class="text-xl text-gray-400 line-through"><?= dinhDangTien($san_pham['gia']) ?></span>
                            <?php
                            $giamPhanTram = round(($san_pham['gia'] - $san_pham['gia_khuyen_mai']) / $san_pham['gia'] * 100);
                            ?>
                            <span class="bg-red-100 text-red-600 text-sm font-semibold px-2 py-1 rounded">-<?= $giamPhanTram ?>%</span>
                        </div>
                    <?php else: ?>
                        <span class="text-3xl font-bold text-primary"><?= dinhDangTien($san_pham['gia']) ?></span>
                    <?php endif; ?>
                </div>

                <!-- Tình trạng -->
                <div class="mb-6">
                    <?php if ($san_pham['so_luong'] > 0): ?>
                        <span class="inline-flex items-center gap-1 text-green-600 text-sm">
                            <i class="fas fa-check-circle"></i> Còn hàng (<?= $san_pham['so_luong'] ?> sản phẩm)
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 text-red-600 text-sm">
                            <i class="fas fa-times-circle"></i> Hết hàng
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Thêm giỏ hàng -->
                <?php if ($san_pham['so_luong'] > 0): ?>
                <form action="<?= DUONG_DAN_TRANG ?>/index.php?trang=them-gio-hang" method="POST" class="flex items-center gap-4 mb-6">
                    <input type="hidden" name="ma_san_pham" value="<?= $san_pham['ma_san_pham'] ?>">
                    <div class="flex items-center border rounded-lg overflow-hidden">
                        <button type="button" onclick="thayDoiSoLuong(-1)" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" name="so_luong" id="soLuong" value="1" min="1" max="<?= $san_pham['so_luong'] ?>"
                               class="w-16 text-center border-x py-2 focus:outline-none">
                        <button type="button" onclick="thayDoiSoLuong(1)" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 text-gray-600">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button type="submit" class="bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-semibold">
                        <i class="fas fa-cart-plus mr-1"></i> Thêm vào giỏ
                    </button>
                </form>
                <?php endif; ?>

                <!-- Cam kết -->
                <div class="grid grid-cols-2 gap-3 text-sm">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-shield-alt text-green-500"></i> Bảo hành chính hãng
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-truck text-blue-500"></i> Giao hàng toàn quốc
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-undo text-yellow-500"></i> Đổi trả 7 ngày
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-headset text-purple-500"></i> Hỗ trợ 24/7
                    </div>
                </div>
            </div>
        </div>

        <!-- Mô tả -->
        <div class="mt-8 border-t pt-6">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Mô tả sản phẩm</h2>
            <div class="prose max-w-none text-gray-600 leading-relaxed">
                <?= nl2br($san_pham['mo_ta']) ?>
            </div>
        </div>
    </div>

    <!-- Sản phẩm liên quan -->
    <?php if (!empty($san_pham_lien_quan)): ?>
    <section class="mt-10" data-scroll="fade-up">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Sản phẩm liên quan</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4" data-scroll-children>
            <?php foreach ($san_pham_lien_quan as $sp): ?>
                <?php include THU_MUC_GIAO_DIEN . '/products/_card.php'; ?>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
</div>

<script>
function thayDoiSoLuong(gia_tri) {
    const input = document.getElementById('soLuong');
    let soLuong = parseInt(input.value) + gia_tri;
    if (soLuong < 1) soLuong = 1;
    if (soLuong > parseInt(input.max)) soLuong = parseInt(input.max);
    input.value = soLuong;
}
</script>
