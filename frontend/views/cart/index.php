<?php
/**
 * Giỏ hàng
 * Biến: $san_pham_gio_hang, $tong_tien
 */
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">Giỏ hàng</span>
    </nav>

    <h1 class="text-2xl font-bold text-gray-800 mb-6" data-scroll="fade-up">Giỏ hàng của bạn</h1>

    <?php if (!empty($san_pham_gio_hang)): ?>
    <div class="grid lg:grid-cols-3 gap-6">
        <!-- Danh sách sản phẩm -->
        <div class="lg:col-span-2 space-y-4" data-scroll-children>
            <?php foreach ($san_pham_gio_hang as $ma => $sp): ?>
            <div class="bg-white rounded-xl shadow-sm border p-4 flex items-center gap-4">
                <div class="w-20 h-20 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                    <?php if (!empty($sp['hinh_anh'])): ?>
                        <img src="<?= UPLOAD_URL ?>/san_pham/<?= $sp['hinh_anh'] ?>"
                             alt="<?= $sp['ten_san_pham'] ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <i class="fas fa-image text-gray-300"></i>
                    <?php endif; ?>
                </div>
                <div class="flex-1 min-w-0">
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chi-tiet-san-pham&duong_dan=<?= $sp['duong_dan'] ?>"
                       class="font-medium text-gray-800 hover:text-primary transition block truncate">
                        <?= $sp['ten_san_pham'] ?>
                    </a>
                    <p class="text-primary font-semibold mt-1"><?= dinhDangTien($sp['gia']) ?></p>
                </div>
                <form action="<?= DUONG_DAN_TRANG ?>/index.php?trang=cap-nhat-gio-hang" method="POST" class="flex items-center gap-2">
                    <input type="hidden" name="ma_san_pham" value="<?= $ma ?>">
                    <div class="flex items-center border rounded-lg overflow-hidden">
                        <button type="submit" name="so_luong" value="<?= $sp['so_luong'] - 1 ?>" class="px-2 py-1 bg-gray-100 hover:bg-gray-200">
                            <i class="fas fa-minus text-xs"></i>
                        </button>
                        <span class="px-3 py-1 text-sm"><?= $sp['so_luong'] ?></span>
                        <button type="submit" name="so_luong" value="<?= $sp['so_luong'] + 1 ?>" class="px-2 py-1 bg-gray-100 hover:bg-gray-200">
                            <i class="fas fa-plus text-xs"></i>
                        </button>
                    </div>
                </form>
                <p class="font-bold text-gray-800 w-28 text-right"><?= dinhDangTien($sp['gia'] * $sp['so_luong']) ?></p>
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=xoa-gio-hang&ma_san_pham=<?= $ma ?>"
                   class="text-red-400 hover:text-red-600 transition" onclick="return confirm('Xóa sản phẩm này?')">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
            <?php endforeach; ?>

            <div class="text-right">
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=xoa-tat-ca-gio-hang"
                   class="text-sm text-red-500 hover:underline" onclick="return confirm('Xóa toàn bộ giỏ hàng?')">
                    <i class="fas fa-trash-alt"></i> Xóa tất cả
                </a>
            </div>
        </div>

        <!-- Tổng tiền -->
        <div class="lg:col-span-1" data-scroll="fade-left">
            <div class="bg-white rounded-xl shadow-sm border p-6 sticky top-20">
                <h3 class="font-bold text-gray-800 mb-4">Tổng đơn hàng</h3>
                <div class="space-y-3 text-sm pb-4 border-b">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Tạm tính</span>
                        <span class="font-medium"><?= dinhDangTien($tong_tien) ?></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Phí vận chuyển</span>
                        <span class="text-green-600 font-medium">Miễn phí</span>
                    </div>
                </div>
                <div class="flex justify-between font-bold text-lg mt-4 mb-6">
                    <span>Tổng cộng</span>
                    <span class="text-primary"><?= dinhDangTien($tong_tien) ?></span>
                </div>
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=thanh-toan"
                   class="block text-center bg-primary text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                    Tiến hành thanh toán
                </a>
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
                   class="block text-center text-primary mt-3 text-sm hover:underline">
                    <i class="fas fa-arrow-left mr-1"></i> Tiếp tục mua sắm
                </a>
            </div>
        </div>
    </div>
    <?php else: ?>
    <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
        <i class="fas fa-shopping-cart text-gray-300 text-5xl mb-4"></i>
        <p class="text-gray-500 mb-4">Giỏ hàng của bạn đang trống.</p>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
           class="inline-block bg-primary text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
            Mua sắm ngay
        </a>
    </div>
    <?php endif; ?>
</div>
