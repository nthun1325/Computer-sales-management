<?php
/**
 * Tìm kiếm sản phẩm
 * Biến: $san_pham, $tu_khoa, $tong_trang, $trang_hien_tai
 */
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Tìm kiếm</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-800 mb-2" data-scroll="fade-up">Kết quả tìm kiếm</h1>
    <p class="text-gray-500 mb-6" data-scroll="fade-up">Từ khóa: "<strong><?= htmlspecialchars($tu_khoa) ?></strong>" - Tìm thấy <?= count($san_pham) ?> sản phẩm</p>

    <?php if (!empty($san_pham)): ?>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-scroll-children>
        <?php foreach ($san_pham as $sp): ?>
            <?php include THU_MUC_GIAO_DIEN . '/products/_card.php'; ?>
        <?php endforeach; ?>
    </div>

    <?php if ($tong_trang > 1): ?>
    <div class="flex justify-center mt-8 gap-1">
        <?php for ($i = 1; $i <= $tong_trang; $i++): ?>
            <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tim-kiem&tu_khoa=<?= urlencode($tu_khoa) ?>&so_trang=<?= $i ?>"
               class="px-3 py-2 text-sm rounded-lg <?= $i == $trang_hien_tai ? 'bg-primary text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' ?> transition">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
    <?php endif; ?>
    <?php else: ?>
    <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
        <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
        <p class="text-gray-500 mb-4">Không tìm thấy sản phẩm nào phù hợp.</p>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="text-primary hover:underline">
            Xem tất cả sản phẩm
        </a>
    </div>
    <?php endif; ?>
</div>
