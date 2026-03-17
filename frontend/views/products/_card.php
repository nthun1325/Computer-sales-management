<?php
/**
 * Card sản phẩm (component dùng lại)
 * Biến: $sp - mảng thông tin sản phẩm
 */
?>
<div class="bg-white rounded-xl shadow-sm border hover:shadow-lg transition group overflow-hidden">
    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chi-tiet-san-pham&duong_dan=<?= $sp['duong_dan'] ?>" class="block">
        <div class="aspect-square bg-gray-100 flex items-center justify-center overflow-hidden">
            <?php if (!empty($sp['hinh_anh'])): ?>
                <img src="<?= UPLOAD_URL ?>/san_pham/<?= $sp['hinh_anh'] ?>"
                     alt="<?= $sp['ten_san_pham'] ?>"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
            <?php else: ?>
                <i class="fas fa-image text-gray-300 text-4xl"></i>
            <?php endif; ?>
        </div>
    </a>
    <div class="p-4">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chi-tiet-san-pham&duong_dan=<?= $sp['duong_dan'] ?>"
           class="block text-sm font-medium text-gray-800 hover:text-primary transition line-clamp-2 mb-2 min-h-[2.5rem]">
            <?= $sp['ten_san_pham'] ?>
        </a>
        <div class="flex items-center gap-2">
            <?php if (!empty($sp['gia_khuyen_mai']) && $sp['gia_khuyen_mai'] > 0): ?>
                <span class="text-red-600 font-bold text-lg"><?= dinhDangTien($sp['gia_khuyen_mai']) ?></span>
                <span class="text-gray-400 text-sm line-through"><?= dinhDangTien($sp['gia']) ?></span>
            <?php else: ?>
                <span class="text-primary font-bold text-lg"><?= dinhDangTien($sp['gia']) ?></span>
            <?php endif; ?>
        </div>
        <div class="flex items-center justify-between mt-3">
            <div class="flex text-yellow-400 text-xs">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="fas fa-star<?= $i <= ($sp['diem_danh_gia'] ?? 0) ? '' : ' text-gray-300' ?>"></i>
                <?php endfor; ?>
            </div>
            <form action="<?= DUONG_DAN_TRANG ?>/index.php?trang=them-gio-hang" method="POST">
                <input type="hidden" name="ma_san_pham" value="<?= $sp['ma_san_pham'] ?>">
                <button type="submit" class="text-sm bg-primary text-white px-3 py-1 rounded-lg hover:bg-blue-700 transition">
                    <i class="fas fa-cart-plus"></i>
                </button>
            </form>
        </div>
    </div>
</div>
