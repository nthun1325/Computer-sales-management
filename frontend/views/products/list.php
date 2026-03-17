<?php
/**
 * Danh sách sản phẩm
 * Biến: $san_pham, $tong_trang, $trang_hien_tai, $danh_muc, $thuong_hieu, $danh_muc_chon, $thuong_hieu_chon
 */

// Hàm tạo URL giữ lại các filter hiện tại
function urlLocSanPham($thamSoThem = [], $thamSoXoa = []) {
    $params = ['trang' => 'san-pham'];
    if (!empty($_GET['danh_muc'])) $params['danh_muc'] = $_GET['danh_muc'];
    if (!empty($_GET['thuong_hieu'])) $params['thuong_hieu'] = $_GET['thuong_hieu'];
    if (!empty($_GET['gia_tu'])) $params['gia_tu'] = $_GET['gia_tu'];
    if (!empty($_GET['gia_den'])) $params['gia_den'] = $_GET['gia_den'];
    if (!empty($_GET['sap_xep'])) $params['sap_xep'] = $_GET['sap_xep'];
    if (!empty($_GET['so_trang'])) $params['so_trang'] = $_GET['so_trang'];

    foreach ($thamSoThem as $k => $v) {
        $params[$k] = $v;
    }
    foreach ($thamSoXoa as $k) {
        unset($params[$k]);
    }
    // Reset trang khi thay đổi filter
    if (!empty($thamSoThem) && !isset($thamSoThem['so_trang'])) {
        unset($params['so_trang']);
    }
    return DUONG_DAN_TRANG . '/index.php?' . http_build_query($params);
}

$sap_xep_hien_tai = $_GET['sap_xep'] ?? '';
$gia_tu = $_GET['gia_tu'] ?? '';
$gia_den = $_GET['gia_den'] ?? '';
$co_loc = !empty($danh_muc_chon) || !empty($thuong_hieu_chon) || $gia_tu !== '' || $gia_den !== '';
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Breadcrumb -->
    <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-primary">Trang chủ</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <?php if (!empty($danh_muc_chon)):
            $tenDanhMucChon = '';
            foreach ($danh_muc as $dm) {
                if ($dm['duong_dan'] === $danh_muc_chon) { $tenDanhMucChon = $dm['ten_danh_muc']; break; }
            }
        ?>
            <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="hover:text-primary">Sản phẩm</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span class="text-gray-800"><?= htmlspecialchars($tenDanhMucChon) ?></span>
        <?php else: ?>
            <span class="text-gray-800">Sản phẩm</span>
        <?php endif; ?>
    </nav>

    <div class="grid lg:grid-cols-4 gap-6">
        <!-- Bộ lọc bên trái -->
        <aside class="lg:col-span-1" data-scroll="fade-right">
            <div class="bg-white rounded-xl shadow-sm border p-5 sticky top-20 space-y-5">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-gray-800 flex items-center gap-2">
                        <i class="fas fa-sliders-h text-primary"></i> Bộ lọc
                    </h3>
                    <?php if ($co_loc): ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="text-xs text-red-500 hover:text-red-700 transition">
                            <i class="fas fa-times mr-1"></i>Xóa lọc
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Bộ lọc đang áp dụng -->
                <?php if ($co_loc): ?>
                <div class="flex flex-wrap gap-2">
                    <?php if (!empty($danh_muc_chon)):
                        $tenDM = '';
                        foreach ($danh_muc as $dm) { if ($dm['duong_dan'] === $danh_muc_chon) { $tenDM = $dm['ten_danh_muc']; break; } }
                    ?>
                        <a href="<?= urlLocSanPham([], ['danh_muc']) ?>" class="inline-flex items-center gap-1 bg-blue-50 text-blue-700 text-xs px-2.5 py-1 rounded-full hover:bg-blue-100 transition" title="Bỏ lọc">
                            <?= htmlspecialchars($tenDM) ?> <i class="fas fa-times text-[10px]"></i>
                        </a>
                    <?php endif; ?>
                    <?php if (!empty($thuong_hieu_chon)):
                        $tenTH = '';
                        foreach ($thuong_hieu as $th) { if ($th['ma_thuong_hieu'] == $thuong_hieu_chon) { $tenTH = $th['ten_thuong_hieu']; break; } }
                    ?>
                        <a href="<?= urlLocSanPham([], ['thuong_hieu']) ?>" class="inline-flex items-center gap-1 bg-purple-50 text-purple-700 text-xs px-2.5 py-1 rounded-full hover:bg-purple-100 transition" title="Bỏ lọc">
                            <?= htmlspecialchars($tenTH) ?> <i class="fas fa-times text-[10px]"></i>
                        </a>
                    <?php endif; ?>
                    <?php if ($gia_tu !== '' || $gia_den !== ''): ?>
                        <a href="<?= urlLocSanPham([], ['gia_tu', 'gia_den']) ?>" class="inline-flex items-center gap-1 bg-green-50 text-green-700 text-xs px-2.5 py-1 rounded-full hover:bg-green-100 transition" title="Bỏ lọc giá">
                            <?= $gia_tu !== '' ? number_format($gia_tu, 0, ',', '.') . 'đ' : '0đ' ?> — <?= $gia_den !== '' ? number_format($gia_den, 0, ',', '.') . 'đ' : '∞' ?>
                            <i class="fas fa-times text-[10px]"></i>
                        </a>
                    <?php endif; ?>
                </div>
                <?php endif; ?>

                <!-- Danh mục -->
                <div>
                    <h4 class="font-semibold text-sm text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-list text-xs text-gray-400"></i> Danh mục
                    </h4>
                    <ul class="space-y-1">
                        <li>
                            <a href="<?= urlLocSanPham([], ['danh_muc']) ?>"
                               class="flex items-center gap-2 text-sm px-3 py-1.5 rounded-lg transition <?= empty($danh_muc_chon) ? 'bg-primary/10 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50' ?>">
                                <?php if (empty($danh_muc_chon)): ?><i class="fas fa-check text-xs"></i><?php endif; ?>
                                Tất cả
                            </a>
                        </li>
                        <?php foreach ($danh_muc as $dm): ?>
                        <li>
                            <a href="<?= urlLocSanPham(['danh_muc' => $dm['duong_dan']]) ?>"
                               class="flex items-center gap-2 text-sm px-3 py-1.5 rounded-lg transition <?= ($danh_muc_chon ?? '') === $dm['duong_dan'] ? 'bg-primary/10 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50' ?>">
                                <?php if (($danh_muc_chon ?? '') === $dm['duong_dan']): ?><i class="fas fa-check text-xs"></i><?php endif; ?>
                                <?= $dm['ten_danh_muc'] ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Thương hiệu -->
                <?php if (!empty($thuong_hieu)): ?>
                <div>
                    <h4 class="font-semibold text-sm text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-tag text-xs text-gray-400"></i> Thương hiệu
                    </h4>
                    <ul class="space-y-1 max-h-48 overflow-y-auto">
                        <?php foreach ($thuong_hieu as $th): ?>
                        <li>
                            <a href="<?= ($thuong_hieu_chon == $th['ma_thuong_hieu']) ? urlLocSanPham([], ['thuong_hieu']) : urlLocSanPham(['thuong_hieu' => $th['ma_thuong_hieu']]) ?>"
                               class="flex items-center gap-2 text-sm px-3 py-1.5 rounded-lg transition <?= ($thuong_hieu_chon ?? '') == $th['ma_thuong_hieu'] ? 'bg-primary/10 text-primary font-medium' : 'text-gray-600 hover:bg-gray-50' ?>">
                                <?php if (($thuong_hieu_chon ?? '') == $th['ma_thuong_hieu']): ?><i class="fas fa-check text-xs"></i><?php endif; ?>
                                <?= $th['ten_thuong_hieu'] ?>
                            </a>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Khoảng giá -->
                <div>
                    <h4 class="font-semibold text-sm text-gray-700 mb-3 flex items-center gap-2">
                        <i class="fas fa-money-bill-wave text-xs text-gray-400"></i> Khoảng giá
                    </h4>
                    <!-- Mức giá nhanh -->
                    <div class="grid grid-cols-2 gap-2 mb-3">
                        <a href="<?= urlLocSanPham(['gia_tu' => 0, 'gia_den' => 10000000]) ?>"
                           class="text-xs text-center border rounded-lg py-1.5 transition <?= ($gia_tu == '0' && $gia_den == '10000000') ? 'border-primary bg-primary/5 text-primary font-medium' : 'text-gray-600 hover:border-primary hover:text-primary' ?>">
                            Dưới 10tr
                        </a>
                        <a href="<?= urlLocSanPham(['gia_tu' => 10000000, 'gia_den' => 20000000]) ?>"
                           class="text-xs text-center border rounded-lg py-1.5 transition <?= ($gia_tu == '10000000' && $gia_den == '20000000') ? 'border-primary bg-primary/5 text-primary font-medium' : 'text-gray-600 hover:border-primary hover:text-primary' ?>">
                            10tr — 20tr
                        </a>
                        <a href="<?= urlLocSanPham(['gia_tu' => 20000000, 'gia_den' => 30000000]) ?>"
                           class="text-xs text-center border rounded-lg py-1.5 transition <?= ($gia_tu == '20000000' && $gia_den == '30000000') ? 'border-primary bg-primary/5 text-primary font-medium' : 'text-gray-600 hover:border-primary hover:text-primary' ?>">
                            20tr — 30tr
                        </a>
                        <a href="<?= urlLocSanPham(['gia_tu' => 30000000]) ?>"
                           class="text-xs text-center border rounded-lg py-1.5 transition <?= ($gia_tu == '30000000' && $gia_den === '') ? 'border-primary bg-primary/5 text-primary font-medium' : 'text-gray-600 hover:border-primary hover:text-primary' ?>">
                            Trên 30tr
                        </a>
                    </div>
                    <!-- Giá tùy chỉnh -->
                    <form method="GET" action="<?= DUONG_DAN_TRANG ?>/index.php">
                        <input type="hidden" name="trang" value="san-pham">
                        <?php if (!empty($danh_muc_chon)): ?><input type="hidden" name="danh_muc" value="<?= htmlspecialchars($danh_muc_chon) ?>"><?php endif; ?>
                        <?php if (!empty($thuong_hieu_chon)): ?><input type="hidden" name="thuong_hieu" value="<?= htmlspecialchars($thuong_hieu_chon) ?>"><?php endif; ?>
                        <?php if (!empty($sap_xep_hien_tai)): ?><input type="hidden" name="sap_xep" value="<?= htmlspecialchars($sap_xep_hien_tai) ?>"><?php endif; ?>
                        <div class="flex items-center gap-2">
                            <input type="number" name="gia_tu" placeholder="Từ" value="<?= htmlspecialchars($gia_tu) ?>"
                                   class="w-full text-xs border rounded-lg px-2.5 py-2 focus:outline-none focus:ring-2 focus:ring-primary/50">
                            <span class="text-gray-400 text-xs">—</span>
                            <input type="number" name="gia_den" placeholder="Đến" value="<?= htmlspecialchars($gia_den) ?>"
                                   class="w-full text-xs border rounded-lg px-2.5 py-2 focus:outline-none focus:ring-2 focus:ring-primary/50">
                        </div>
                        <button type="submit" class="w-full text-xs bg-primary text-white py-2 rounded-lg hover:bg-blue-700 transition mt-2">
                            <i class="fas fa-filter mr-1"></i> Áp dụng
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Danh sách sản phẩm -->
        <div class="lg:col-span-3">
            <!-- Thanh sắp xếp -->
            <div class="bg-white rounded-xl shadow-sm border px-4 py-3 flex items-center justify-between mb-4" data-scroll="fade-up">
                <p class="text-sm text-gray-500">
                    <span class="font-medium text-gray-700"><?= count($san_pham) ?></span> sản phẩm
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-400 hidden sm:inline">Sắp xếp:</span>
                    <div class="flex gap-1">
                        <a href="<?= urlLocSanPham([], ['sap_xep']) ?>"
                           class="text-xs px-3 py-1.5 rounded-lg transition <?= $sap_xep_hien_tai === '' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Mới nhất
                        </a>
                        <a href="<?= urlLocSanPham(['sap_xep' => 'gia_tang']) ?>"
                           class="text-xs px-3 py-1.5 rounded-lg transition <?= $sap_xep_hien_tai === 'gia_tang' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Giá <i class="fas fa-arrow-up text-[10px]"></i>
                        </a>
                        <a href="<?= urlLocSanPham(['sap_xep' => 'gia_giam']) ?>"
                           class="text-xs px-3 py-1.5 rounded-lg transition <?= $sap_xep_hien_tai === 'gia_giam' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Giá <i class="fas fa-arrow-down text-[10px]"></i>
                        </a>
                        <a href="<?= urlLocSanPham(['sap_xep' => 'xem_nhieu']) ?>"
                           class="text-xs px-3 py-1.5 rounded-lg transition <?= $sap_xep_hien_tai === 'xem_nhieu' ? 'bg-primary text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' ?>">
                            Phổ biến
                        </a>
                    </div>
                </div>
            </div>

            <?php if (!empty($san_pham)): ?>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4" data-scroll-children>
                <?php foreach ($san_pham as $sp): ?>
                    <?php include THU_MUC_GIAO_DIEN . '/products/_card.php'; ?>
                <?php endforeach; ?>
            </div>

            <!-- Phân trang -->
            <?php if ($tong_trang > 1): ?>
            <div class="flex justify-center mt-8 gap-1">
                <?php if ($trang_hien_tai > 1): ?>
                    <a href="<?= urlLocSanPham(['so_trang' => $trang_hien_tai - 1]) ?>"
                       class="px-3 py-2 text-sm rounded-lg bg-white border text-gray-600 hover:bg-gray-50 transition">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $tong_trang; $i++): ?>
                    <a href="<?= urlLocSanPham(['so_trang' => $i]) ?>"
                       class="px-3 py-2 text-sm rounded-lg <?= $i == $trang_hien_tai ? 'bg-primary text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' ?> transition">
                        <?= $i ?>
                    </a>
                <?php endfor; ?>
                <?php if ($trang_hien_tai < $tong_trang): ?>
                    <a href="<?= urlLocSanPham(['so_trang' => $trang_hien_tai + 1]) ?>"
                       class="px-3 py-2 text-sm rounded-lg bg-white border text-gray-600 hover:bg-gray-50 transition">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            <?php else: ?>
            <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
                <i class="fas fa-box-open text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500 mb-4">Không tìm thấy sản phẩm nào.</p>
                <?php if ($co_loc): ?>
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="text-sm text-primary hover:underline">
                        <i class="fas fa-times mr-1"></i> Xóa bộ lọc
                    </a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
