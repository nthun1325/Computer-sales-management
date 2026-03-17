<?php
/**
 * Sidebar quản trị - Modern Design
 */
$trang_hien_tai = $_GET['trang'] ?? 'bang-dieu-khien';

// Menu items config
$menu_items = [
    ['nhom' => 'TỔNG QUAN'],
    ['trang' => 'bang-dieu-khien', 'icon' => 'fa-gauge-high', 'ten' => 'Bảng điều khiển'],
    ['trang' => 'thong-ke', 'icon' => 'fa-chart-pie', 'ten' => 'Thống kê'],
    ['nhom' => 'QUẢN LÝ'],
    ['trang' => 'san-pham', 'icon' => 'fa-laptop', 'ten' => 'Sản phẩm', 'match' => 'san-pham'],
    ['trang' => 'danh-muc', 'icon' => 'fa-folder-open', 'ten' => 'Danh mục', 'match' => 'danh-muc'],
    ['trang' => 'don-hang', 'icon' => 'fa-cart-shopping', 'ten' => 'Đơn hàng', 'match' => 'don-hang'],
    ['trang' => 'nguoi-dung', 'icon' => 'fa-users', 'ten' => 'Người dùng', 'match' => 'nguoi-dung'],
];

function isMenuActive($trang_hien_tai, $item) {
    if (isset($item['match'])) {
        return strpos($trang_hien_tai, $item['match']) !== false;
    }
    return $trang_hien_tai === $item['trang'];
}
?>
<aside class="w-[260px] bg-sidebar h-screen flex-shrink-0 flex flex-col sticky top-0 overflow-y-auto">
    <!-- Logo -->
    <div class="h-16 flex items-center px-5 border-b border-white/5">
        <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php" class="flex items-center gap-3 group">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-500/30 group-hover:shadow-indigo-500/50 transition-all duration-300 group-hover:scale-105">
                <i class="fas fa-microchip text-white text-sm"></i>
            </div>
            <div>
                <h1 class="text-white font-extrabold text-[15px] leading-tight tracking-tight"><?= TEN_TRANG ?></h1>
                <p class="text-indigo-400/60 text-[10px] font-semibold tracking-wider uppercase">Admin Panel</p>
            </div>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 py-4 px-3 space-y-0.5 overflow-y-auto">
        <?php foreach ($menu_items as $item): ?>
            <?php if (isset($item['nhom'])): ?>
                <div class="px-3 pt-5 pb-2 first:pt-1">
                    <span class="text-[10px] font-bold text-slate-500 tracking-[0.15em]"><?= $item['nhom'] ?></span>
                </div>
            <?php else: ?>
                <?php $active = isMenuActive($trang_hien_tai, $item); ?>
                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=<?= $item['trang'] ?>"
                   class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium <?= $active ? 'active' : 'text-slate-400' ?>">
                    <div class="w-8 h-8 rounded-lg <?= $active ? 'bg-white/20' : 'bg-slate-800' ?> flex items-center justify-center flex-shrink-0 transition">
                        <i class="fas <?= $item['icon'] ?> text-xs <?= $active ? 'text-white' : 'text-slate-500' ?>"></i>
                    </div>
                    <span><?= $item['ten'] ?></span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>

    <!-- Bottom section -->
    <div class="p-3 border-t border-white/5">
        <!-- Quick links -->
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" 
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-slate-400">
            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-store text-xs text-slate-500"></i>
            </div>
            <span>Về cửa hàng</span>
        </a>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-xuat" 
           class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-[13px] font-medium text-red-400/70 hover:!text-red-400 hover:!bg-red-500/10">
            <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-right-from-bracket text-xs text-red-400/60"></i>
            </div>
            <span>Đăng xuất</span>
        </a>
    </div>
</aside>
