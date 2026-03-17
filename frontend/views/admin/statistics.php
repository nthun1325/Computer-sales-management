<?php
// views/quan_tri/thong_ke.php
// Giao diện thống kê, báo cáo tổng hợp

// Chuẩn bị dữ liệu biểu đồ doanh thu theo tháng
$nhan_thang = [];
$du_lieu_doanh_thu = [];
$du_lieu_don_hang = [];
for ($i = 1; $i <= 12; $i++) {
    $nhan_thang[] = 'Tháng ' . $i;
    $du_lieu_doanh_thu[$i] = 0;
    $du_lieu_don_hang[$i] = 0;
}
if (!empty($doanh_thu_theo_thang)) {
    foreach ($doanh_thu_theo_thang as $dt) {
        $du_lieu_doanh_thu[(int)$dt['thang']] = (float)$dt['doanh_thu'];
        $du_lieu_don_hang[(int)$dt['thang']] = (int)$dt['so_don'];
    }
}

// Chuẩn bị dữ liệu biểu đồ trạng thái đơn hàng
$ten_trang_thai = [
    'cho_xu_ly' => 'Chờ xử lý',
    'da_xac_nhan' => 'Đã xác nhận',
    'dang_giao' => 'Đang giao',
    'da_giao' => 'Đã giao',
    'da_huy' => 'Đã hủy',
];
$mau_trang_thai = [
    'cho_xu_ly' => '#f59e0b',
    'da_xac_nhan' => '#3b82f6',
    'dang_giao' => '#6366f1',
    'da_giao' => '#10b981',
    'da_huy' => '#ef4444',
];
$nhan_trang_thai = [];
$du_lieu_trang_thai = [];
$mau_bieu_do = [];
if (!empty($don_theo_trang_thai)) {
    foreach ($don_theo_trang_thai as $tt) {
        $nhan_trang_thai[] = $ten_trang_thai[$tt['trang_thai']] ?? $tt['trang_thai'];
        $du_lieu_trang_thai[] = (int)$tt['so_luong'];
        $mau_bieu_do[] = $mau_trang_thai[$tt['trang_thai']] ?? '#9ca3af';
    }
}
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div class="p-6">
    <!-- Tiêu đề + Bộ lọc -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <h1 class="text-3xl font-extrabold text-blue-700 flex items-center gap-2">
            <i class="fas fa-chart-bar"></i> Thống kê & Báo cáo
        </h1>
        <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-1">
            <i class="fas fa-search-plus"></i> Chi tiết
        </a>
    </div>

    <!-- Bộ lọc từ ngày đến ngày -->
    <form method="get" class="mb-6 bg-white rounded-xl shadow-sm border p-5">
        <input type="hidden" name="trang" value="thong-ke">
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
            <div>
                <label for="tu_ngay" class="block text-sm font-medium text-gray-700 mb-1">Từ ngày</label>
                <input type="date" name="tu_ngay" id="tu_ngay" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400" value="<?= htmlspecialchars($tu_ngay ?? '') ?>">
            </div>
            <div>
                <label for="den_ngay" class="block text-sm font-medium text-gray-700 mb-1">Đến ngày</label>
                <input type="date" name="den_ngay" id="den_ngay" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400" value="<?= htmlspecialchars($den_ngay ?? '') ?>">
            </div>
            <div>
                <label for="nam" class="block text-sm font-medium text-gray-700 mb-1">Năm (biểu đồ tháng)</label>
                <select name="nam" id="nam" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-blue-400 focus:border-blue-400">
                    <?php for ($y = date('Y'); $y >= date('Y') - 5; $y--): ?>
                        <option value="<?= $y ?>" <?= $y == $nam ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow w-full font-semibold flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-filter"></i> Lọc
                </button>
            </div>
            <div>
                <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke" class="block text-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2 rounded-lg w-full font-semibold transition-colors">
                    <i class="fas fa-redo"></i> Đặt lại
                </a>
            </div>
        </div>
        <!-- Nút lọc nhanh -->
        <div class="flex flex-wrap gap-2 mt-4">
            <?php
            $ngay_hom_nay = date('Y-m-d');
            $ngay_hom_qua = date('Y-m-d', strtotime('-1 day'));
            $ngay_7_ngay = date('Y-m-d', strtotime('-7 days'));
            $ngay_30_ngay = date('Y-m-d', strtotime('-30 days'));
            $ngay_dau_thang_loc = date('Y-m-01');
            $ngay_dau_quy = date('Y-m-01', strtotime('first day of -' . ((date('n') - 1) % 3) . ' months'));
            $ngay_dau_nam = date('Y-01-01');
            ?>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_hom_nay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_hom_nay && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">Hôm nay</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_hom_qua ?>&den_ngay=<?= $ngay_hom_qua ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_hom_qua && ($den_ngay ?? '') === $ngay_hom_qua ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">Hôm qua</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_7_ngay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_7_ngay && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">7 ngày qua</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_dau_thang_loc ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_dau_thang_loc && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">Tháng này</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_30_ngay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_30_ngay && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">30 ngày qua</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_dau_quy ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_dau_quy && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">Quý này</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke&nam=<?= $nam ?>&tu_ngay=<?= $ngay_dau_nam ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-blue-100 text-gray-700 hover:text-blue-700 px-3 py-1.5 rounded-full transition-colors <?= ($tu_ngay ?? '') === $ngay_dau_nam && ($den_ngay ?? '') === $ngay_hom_nay ? 'bg-blue-100 text-blue-700 font-bold' : '' ?>">Năm nay</a>
        </div>
    </form>

    <?php if ($tu_ngay && $den_ngay): ?>
    <div class="mb-6 bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 flex items-center gap-2 text-sm text-blue-700">
        <i class="fas fa-filter"></i>
        <span>Đang lọc: <strong><?= date('d/m/Y', strtotime($tu_ngay)) ?></strong> đến <strong><?= date('d/m/Y', strtotime($den_ngay)) ?></strong></span>
        <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke" class="ml-auto text-blue-500 hover:text-blue-800"><i class="fas fa-times"></i> Bỏ lọc</a>
    </div>
    <?php endif; ?>

    <!-- Thẻ tổng quan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <!-- Doanh thu tổng -->
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium"><?= ($tu_ngay && $den_ngay) ? 'Doanh thu khoảng lọc' : 'Tổng doanh thu' ?></p>
                    <p class="text-2xl font-bold mt-1"><?= dinhDangTien($tong_doanh_thu['doanh_thu'] ?? 0) ?></p>
                    <p class="text-green-200 text-xs mt-1"><?= $tong_doanh_thu['tong_don'] ?? 0 ?> đơn hàng</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-coins text-xl"></i>
                </div>
            </div>
        </div>
        <!-- Doanh thu tháng này -->
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Tháng này</p>
                    <p class="text-2xl font-bold mt-1"><?= dinhDangTien($doanh_thu_thang['doanh_thu'] ?? 0) ?></p>
                    <p class="text-blue-200 text-xs mt-1"><?= $doanh_thu_thang['tong_don'] ?? 0 ?> đơn hàng</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-calendar-alt text-xl"></i>
                </div>
            </div>
        </div>
        <!-- Đơn hôm nay -->
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Hôm nay</p>
                    <p class="text-2xl font-bold mt-1"><?= dinhDangTien($don_hom_nay['doanh_thu'] ?? 0) ?></p>
                    <p class="text-orange-200 text-xs mt-1"><?= $don_hom_nay['so_don'] ?? 0 ?> đơn hàng</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-clock text-xl"></i>
                </div>
            </div>
        </div>
        <!-- Tổng người dùng -->
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Người dùng</p>
                    <p class="text-2xl font-bold mt-1"><?= number_format($tong_nguoi_dung) ?></p>
                    <p class="text-purple-200 text-xs mt-1">Tổng tài khoản</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-users text-xl"></i>
                </div>
            </div>
        </div>
        <!-- Giá trị TB -->
        <div class="bg-gradient-to-br from-teal-500 to-teal-600 rounded-xl shadow-lg p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-100 text-sm font-medium">Giá trị TB/đơn</p>
                    <p class="text-2xl font-bold mt-1"><?= dinhDangTien($gia_tri_tb) ?></p>
                    <p class="text-teal-200 text-xs mt-1"><?= number_format($tong_don_hang) ?> đơn tổng</p>
                </div>
                <div class="w-12 h-12 bg-white/20 rounded-lg flex items-center justify-center">
                    <i class="fas fa-chart-line text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Biểu đồ -->
    <?php if (!empty($doanh_thu_theo_ngay)): ?>
    <!-- Biểu đồ doanh thu theo ngày (khi lọc) -->
    <?php
    $nhan_ngay_loc = [];
    $dl_dt_ngay = [];
    $dl_don_ngay = [];
    foreach ($doanh_thu_theo_ngay as $row) {
        $nhan_ngay_loc[] = date('d/m', strtotime($row['ngay']));
        $dl_dt_ngay[] = (float)$row['doanh_thu'];
        $dl_don_ngay[] = (int)$row['so_don'];
    }
    ?>
    <div class="bg-white rounded-xl shadow-sm border p-6 mb-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-chart-area text-green-500"></i> Doanh thu theo ngày (<?= date('d/m/Y', strtotime($tu_ngay)) ?> - <?= date('d/m/Y', strtotime($den_ngay)) ?>)
        </h2>
        <canvas id="bieuDoDoanhThuNgay" height="100"></canvas>
    </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Biểu đồ doanh thu theo tháng -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-area text-blue-500"></i> Doanh thu theo tháng (<?= $nam ?>)
            </h2>
            <canvas id="bieuDoDoanhThu" height="120"></canvas>
        </div>
        <!-- Biểu đồ trạng thái đơn hàng -->
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i class="fas fa-chart-pie text-purple-500"></i> Trạng thái đơn hàng
            </h2>
            <canvas id="bieuDoTrangThai" height="200"></canvas>
        </div>
    </div>

    <!-- Bảng dữ liệu -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Top sản phẩm bán chạy -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b bg-gradient-to-r from-blue-50 to-white">
                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-fire text-red-500"></i> Top sản phẩm bán chạy
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="text-left px-6 py-3">#</th>
                            <th class="text-left px-6 py-3">Sản phẩm</th>
                            <th class="text-right px-6 py-3">Đã bán</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (!empty($san_pham_ban_chay)): ?>
                            <?php foreach ($san_pham_ban_chay as $i => $sp): ?>
                            <tr class="hover:bg-blue-50 transition-colors">
                                <td class="px-6 py-3">
                                    <?php if ($i < 3): ?>
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold text-white <?= $i === 0 ? 'bg-yellow-500' : ($i === 1 ? 'bg-gray-400' : 'bg-amber-600') ?>"><?= $i + 1 ?></span>
                                    <?php else: ?>
                                        <span class="text-gray-500"><?= $i + 1 ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="flex items-center gap-3">
                                        <?php if (!empty($sp['hinh_anh'])): ?>
                                            <img src="<?= UPLOAD_URL ?>/san_pham/<?= htmlspecialchars($sp['hinh_anh']) ?>" alt="" class="w-10 h-10 object-cover rounded-lg border">
                                        <?php else: ?>
                                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400"><i class="fas fa-image"></i></div>
                                        <?php endif; ?>
                                        <span class="font-medium"><?= htmlspecialchars($sp['ten_san_pham']) ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-3 text-right font-bold text-blue-600"><?= number_format($sp['so_luong_ban']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="px-6 py-8 text-center text-gray-400">Chưa có dữ liệu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top khách hàng -->
        <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
            <div class="px-6 py-4 border-b bg-gradient-to-r from-purple-50 to-white">
                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-crown text-yellow-500"></i> Top khách hàng
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                        <tr>
                            <th class="text-left px-6 py-3">#</th>
                            <th class="text-left px-6 py-3">Khách hàng</th>
                            <th class="text-right px-6 py-3">Số đơn</th>
                            <th class="text-right px-6 py-3">Tổng chi tiêu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (!empty($top_khach_hang)): ?>
                            <?php foreach ($top_khach_hang as $i => $kh): ?>
                            <tr class="hover:bg-purple-50 transition-colors">
                                <td class="px-6 py-3">
                                    <?php if ($i < 3): ?>
                                        <span class="inline-flex items-center justify-center w-6 h-6 rounded-full text-xs font-bold text-white <?= $i === 0 ? 'bg-yellow-500' : ($i === 1 ? 'bg-gray-400' : 'bg-amber-600') ?>"><?= $i + 1 ?></span>
                                    <?php else: ?>
                                        <span class="text-gray-500"><?= $i + 1 ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-3">
                                    <div class="font-medium"><?= htmlspecialchars($kh['ho_ten']) ?></div>
                                    <div class="text-xs text-gray-400"><?= htmlspecialchars($kh['email']) ?></div>
                                </td>
                                <td class="px-6 py-3 text-right font-semibold"><?= $kh['so_don'] ?></td>
                                <td class="px-6 py-3 text-right font-bold text-green-600"><?= dinhDangTien($kh['tong_chi_tieu']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">Chưa có dữ liệu</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Đơn hàng gần đây -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b flex items-center justify-between bg-gradient-to-r from-green-50 to-white">
            <h2 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-shopping-bag text-green-500"></i> Đơn hàng gần đây
            </h2>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang" class="text-sm text-primary hover:underline">Xem tất cả <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                    <tr>
                        <th class="text-left px-6 py-3">Mã đơn</th>
                        <th class="text-left px-6 py-3">Khách hàng</th>
                        <th class="text-right px-6 py-3">Tổng tiền</th>
                        <th class="text-center px-6 py-3">Trạng thái</th>
                        <th class="text-left px-6 py-3">Ngày đặt</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php if (!empty($don_hang_gan_day)): ?>
                        <?php foreach ($don_hang_gan_day as $dh): ?>
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-3 font-medium text-blue-600">#<?= htmlspecialchars($dh['ma_don'] ?? $dh['ma_don_hang']) ?></td>
                            <td class="px-6 py-3"><?= htmlspecialchars($dh['ho_ten'] ?? $dh['ten_nguoi_dat'] ?? 'N/A') ?></td>
                            <td class="px-6 py-3 text-right font-bold text-green-600"><?= dinhDangTien($dh['tong_tien']) ?></td>
                            <td class="px-6 py-3 text-center"><?= layNhanTrangThaiDon($dh['trang_thai']) ?></td>
                            <td class="px-6 py-3 text-gray-500"><?= date('d/m/Y H:i', strtotime($dh['ngay_tao'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="px-6 py-8 text-center text-gray-400">Chưa có đơn hàng nào</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
// Biểu đồ doanh thu theo tháng
const ctxDoanhThu = document.getElementById('bieuDoDoanhThu').getContext('2d');
new Chart(ctxDoanhThu, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_values($nhan_thang)) ?>,
        datasets: [
            {
                label: 'Doanh thu (VNĐ)',
                data: <?= json_encode(array_values($du_lieu_doanh_thu)) ?>,
                backgroundColor: 'rgba(59, 130, 246, 0.7)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1,
                borderRadius: 6,
                yAxisID: 'y'
            },
            {
                label: 'Số đơn hàng',
                data: <?= json_encode(array_values($du_lieu_don_hang)) ?>,
                type: 'line',
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderWidth: 3,
                pointRadius: 5,
                pointBackgroundColor: '#f59e0b',
                tension: 0.3,
                fill: true,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top' },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        if (ctx.datasetIndex === 0) {
                            return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(ctx.raw) + ' VNĐ';
                        }
                        return 'Số đơn: ' + ctx.raw;
                    }
                }
            }
        },
        scales: {
            y: {
                type: 'linear', position: 'left',
                ticks: {
                    callback: function(v) { return new Intl.NumberFormat('vi-VN', {notation: 'compact'}).format(v); }
                },
                grid: { color: 'rgba(0,0,0,0.05)' }
            },
            y1: {
                type: 'linear', position: 'right',
                grid: { drawOnChartArea: false },
                ticks: { stepSize: 1 }
            },
            x: { grid: { display: false } }
        }
    }
});

// Biểu đồ trạng thái đơn hàng
const ctxTrangThai = document.getElementById('bieuDoTrangThai').getContext('2d');
new Chart(ctxTrangThai, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode($nhan_trang_thai) ?>,
        datasets: [{
            data: <?= json_encode($du_lieu_trang_thai) ?>,
            backgroundColor: <?= json_encode($mau_bieu_do) ?>,
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 15, usePointStyle: true, pointStyle: 'circle' }
            },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                        const pct = ((ctx.raw / total) * 100).toFixed(1);
                        return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                    }
                }
            }
        },
        cutout: '60%'
    }
});

<?php if (!empty($doanh_thu_theo_ngay)): ?>
// Biểu đồ doanh thu theo ngày (khi lọc khoảng ngày)
const ctxDoanhThuNgay = document.getElementById('bieuDoDoanhThuNgay').getContext('2d');
new Chart(ctxDoanhThuNgay, {
    type: 'line',
    data: {
        labels: <?= json_encode($nhan_ngay_loc) ?>,
        datasets: [
            {
                label: 'Doanh thu (VNĐ)',
                data: <?= json_encode($dl_dt_ngay) ?>,
                borderColor: '#10b981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true,
                pointRadius: 4,
                pointBackgroundColor: '#10b981',
                yAxisID: 'y'
            },
            {
                label: 'Số đơn hàng',
                data: <?= json_encode($dl_don_ngay) ?>,
                borderColor: '#f59e0b',
                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                borderWidth: 2,
                tension: 0.3,
                fill: false,
                pointRadius: 4,
                pointBackgroundColor: '#f59e0b',
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        if (ctx.datasetIndex === 0) return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(ctx.raw) + ' VNĐ';
                        return 'Số đơn: ' + ctx.raw;
                    }
                }
            }
        },
        scales: {
            y: { type: 'linear', position: 'left', ticks: { callback: function(v) { return new Intl.NumberFormat('vi-VN', {notation:'compact'}).format(v); } }, grid: { color: 'rgba(0,0,0,0.05)' } },
            y1: { type: 'linear', position: 'right', grid: { drawOnChartArea: false }, ticks: { stepSize: 1 } },
            x: { grid: { display: false } }
        }
    }
});
<?php endif; ?>
</script>
