<?php
// views/quan_tri/thong_ke_chi_tiet.php
// Trang thống kê chi tiết theo khoảng ngày
?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<div class="p-6">
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-purple-700 flex items-center gap-2">
                <i class="fas fa-chart-line"></i> Thống kê chi tiết
            </h1>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke" class="text-sm text-primary hover:underline mt-1 inline-block">
                <i class="fas fa-arrow-left mr-1"></i>Quay về tổng quan
            </a>
        </div>
    </div>

    <!-- Bộ lọc -->
    <form method="get" class="mb-8 bg-white rounded-xl shadow-sm border p-6">
        <input type="hidden" name="trang" value="thong-ke-chi-tiet">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            <div>
                <label for="tu_ngay" class="block text-sm font-medium text-gray-700 mb-1">Từ ngày</label>
                <input type="date" name="tu_ngay" id="tu_ngay" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-purple-400 focus:border-purple-400" value="<?= htmlspecialchars($tu_ngay) ?>">
            </div>
            <div>
                <label for="den_ngay" class="block text-sm font-medium text-gray-700 mb-1">Đến ngày</label>
                <input type="date" name="den_ngay" id="den_ngay" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-purple-400 focus:border-purple-400" value="<?= htmlspecialchars($den_ngay) ?>">
            </div>
            <div>
                <label for="loai" class="block text-sm font-medium text-gray-700 mb-1">Loại thống kê</label>
                <select name="loai" id="loai" class="border border-gray-300 rounded-lg px-3 py-2 w-full focus:ring-2 focus:ring-purple-400 focus:border-purple-400">
                    <option value="doanh_thu" <?= $loai == 'doanh_thu' ? 'selected' : '' ?>>Doanh thu theo ngày</option>
                    <option value="don_hang" <?= $loai == 'don_hang' ? 'selected' : '' ?>>Chi tiết đơn hàng</option>
                    <option value="san_pham" <?= $loai == 'san_pham' ? 'selected' : '' ?>>Sản phẩm bán chạy</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2 rounded-lg shadow w-full font-semibold flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-search"></i> Xem thống kê
                </button>
            </div>
        </div>
        <!-- Nút lọc nhanh -->
        <div class="flex flex-wrap gap-2 mt-4">
            <?php
            $ngay_hom_nay = date('Y-m-d');
            $ngay_7_ngay = date('Y-m-d', strtotime('-7 days'));
            $ngay_30_ngay = date('Y-m-d', strtotime('-30 days'));
            $ngay_dau_thang = date('Y-m-01');
            $ngay_dau_quy = date('Y-m-01', strtotime('first day of -' . ((date('n') - 1) % 3) . ' months'));
            ?>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet&loai=<?= $loai ?>&tu_ngay=<?= $ngay_hom_nay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 px-3 py-1 rounded-full transition-colors">Hôm nay</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet&loai=<?= $loai ?>&tu_ngay=<?= $ngay_7_ngay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 px-3 py-1 rounded-full transition-colors">7 ngày qua</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet&loai=<?= $loai ?>&tu_ngay=<?= $ngay_dau_thang ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 px-3 py-1 rounded-full transition-colors">Tháng này</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet&loai=<?= $loai ?>&tu_ngay=<?= $ngay_30_ngay ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 px-3 py-1 rounded-full transition-colors">30 ngày qua</a>
            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=thong-ke-chi-tiet&loai=<?= $loai ?>&tu_ngay=<?= $ngay_dau_quy ?>&den_ngay=<?= $ngay_hom_nay ?>" class="text-xs bg-gray-100 hover:bg-purple-100 text-gray-700 hover:text-purple-700 px-3 py-1 rounded-full transition-colors">Quý này</a>
        </div>
    </form>

    <!-- Kết quả thống kê -->
    <div id="thong-ke-ket-qua">
        <?php if ($loai === 'doanh_thu' && !empty($du_lieu_bieu_do)): ?>
            <!-- Thống kê doanh thu -->
            <?php
            $tong_dt = 0;
            $tong_don_kq = 0;
            $nhan_ngay = [];
            $dl_dt = [];
            $dl_don = [];
            foreach ($du_lieu_bieu_do as $row) {
                $nhan_ngay[] = date('d/m', strtotime($row['ngay']));
                $dl_dt[] = (float)$row['doanh_thu'];
                $dl_don[] = (int)$row['so_don'];
                $tong_dt += (float)$row['doanh_thu'];
                $tong_don_kq += (int)$row['so_don'];
            }
            ?>
            <!-- Tổng kết -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                    <p class="text-sm text-green-700 font-medium">Tổng doanh thu</p>
                    <p class="text-2xl font-bold text-green-700 mt-1"><?= dinhDangTien($tong_dt) ?></p>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
                    <p class="text-sm text-blue-700 font-medium">Tổng đơn hàng</p>
                    <p class="text-2xl font-bold text-blue-700 mt-1"><?= number_format($tong_don_kq) ?></p>
                </div>
                <div class="bg-purple-50 border border-purple-200 rounded-xl p-4 text-center">
                    <p class="text-sm text-purple-700 font-medium">TB/ngày</p>
                    <p class="text-2xl font-bold text-purple-700 mt-1"><?= dinhDangTien(count($du_lieu_bieu_do) > 0 ? $tong_dt / count($du_lieu_bieu_do) : 0) ?></p>
                </div>
            </div>
            <!-- Biểu đồ -->
            <div class="bg-white rounded-xl shadow-sm border p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fas fa-chart-area text-green-500 mr-2"></i>Biểu đồ doanh thu</h3>
                <canvas id="bieuDoDTChiTiet" height="100"></canvas>
            </div>
            <!-- Bảng chi tiết -->
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-6 py-4 border-b"><h3 class="font-bold text-gray-800"><i class="fas fa-table text-blue-500 mr-2"></i>Doanh thu theo ngày</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="text-left px-6 py-3">Ngày</th>
                                <th class="text-right px-6 py-3">Số đơn hàng</th>
                                <th class="text-right px-6 py-3">Doanh thu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($du_lieu_bieu_do as $row): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-medium"><?= date('d/m/Y', strtotime($row['ngay'])) ?></td>
                                <td class="px-6 py-3 text-right"><?= number_format($row['so_don']) ?></td>
                                <td class="px-6 py-3 text-right font-bold text-green-600"><?= dinhDangTien($row['doanh_thu']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot class="bg-gray-50 font-bold">
                            <tr>
                                <td class="px-6 py-3">Tổng cộng</td>
                                <td class="px-6 py-3 text-right"><?= number_format($tong_don_kq) ?></td>
                                <td class="px-6 py-3 text-right text-green-700"><?= dinhDangTien($tong_dt) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <script>
            const ctxDT = document.getElementById('bieuDoDTChiTiet').getContext('2d');
            new Chart(ctxDT, {
                type: 'line',
                data: {
                    labels: <?= json_encode($nhan_ngay) ?>,
                    datasets: [{
                        label: 'Doanh thu (VNĐ)',
                        data: <?= json_encode($dl_dt) ?>,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        tension: 0.3,
                        fill: true,
                        pointRadius: 4,
                        pointBackgroundColor: '#10b981'
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(ctx) { return 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(ctx.raw) + ' VNĐ'; }
                            }
                        }
                    },
                    scales: {
                        y: { ticks: { callback: function(v) { return new Intl.NumberFormat('vi-VN', {notation:'compact'}).format(v); } }, grid: { color: 'rgba(0,0,0,0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
            </script>

        <?php elseif ($loai === 'don_hang' && !empty($du_lieu_bieu_do)): ?>
            <!-- Chi tiết đơn hàng -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 text-center">
                    <p class="text-sm text-blue-700 font-medium">Tổng đơn hàng</p>
                    <p class="text-2xl font-bold text-blue-700 mt-1"><?= number_format($thong_ke['tong_don'] ?? 0) ?></p>
                </div>
                <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                    <p class="text-sm text-green-700 font-medium">Tổng doanh thu</p>
                    <p class="text-2xl font-bold text-green-700 mt-1"><?= dinhDangTien($thong_ke['doanh_thu'] ?? 0) ?></p>
                </div>
            </div>
            <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                <div class="px-6 py-4 border-b"><h3 class="font-bold text-gray-800"><i class="fas fa-list text-blue-500 mr-2"></i>Danh sách đơn hàng</h3></div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                            <tr>
                                <th class="text-left px-6 py-3">Mã đơn</th>
                                <th class="text-left px-6 py-3">Khách hàng</th>
                                <th class="text-left px-6 py-3">Ngày đặt</th>
                                <th class="text-right px-6 py-3">Tổng tiền</th>
                                <th class="text-center px-6 py-3">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y">
                            <?php foreach ($du_lieu_bieu_do as $dh): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-3 font-medium text-blue-600">#<?= htmlspecialchars($dh['ma_don_hang']) ?></td>
                                <td class="px-6 py-3"><?= htmlspecialchars($dh['ten_khach'] ?? 'N/A') ?></td>
                                <td class="px-6 py-3 text-gray-500"><?= date('d/m/Y H:i', strtotime($dh['ngay_tao'])) ?></td>
                                <td class="px-6 py-3 text-right font-bold text-green-600"><?= dinhDangTien($dh['tong_tien']) ?></td>
                                <td class="px-6 py-3 text-center"><?= layNhanTrangThaiDon($dh['trang_thai']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        <?php elseif ($loai === 'san_pham' && !empty($du_lieu_bieu_do)): ?>
            <!-- Sản phẩm bán chạy -->
            <?php
            $nhan_sp = [];
            $dl_sp = [];
            $mau_sp = ['#3b82f6','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899','#14b8a6','#f97316','#6366f1','#84cc16'];
            foreach ($du_lieu_bieu_do as $i => $item) {
                $nhan_sp[] = mb_substr($item['ten_san_pham'], 0, 25);
                $dl_sp[] = (int)$item['so_luong_ban'];
            }
            ?>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Biểu đồ -->
                <div class="bg-white rounded-xl shadow-sm border p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-4"><i class="fas fa-chart-bar text-purple-500 mr-2"></i>Biểu đồ sản phẩm bán chạy</h3>
                    <canvas id="bieuDoSP" height="200"></canvas>
                </div>
                <!-- Bảng -->
                <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
                    <div class="px-6 py-4 border-b"><h3 class="font-bold text-gray-800"><i class="fas fa-trophy text-yellow-500 mr-2"></i>Xếp hạng sản phẩm</h3></div>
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
                                <?php foreach ($du_lieu_bieu_do as $i => $item): ?>
                                <tr class="hover:bg-purple-50">
                                    <td class="px-6 py-3">
                                        <?php if ($i < 3): ?>
                                            <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold text-white <?= $i === 0 ? 'bg-yellow-500' : ($i === 1 ? 'bg-gray-400' : 'bg-amber-600') ?>">
                                                <?= $i === 0 ? '🥇' : ($i === 1 ? '🥈' : '🥉') ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-gray-500 font-medium"><?= $i + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <?php if (!empty($item['hinh_anh'])): ?>
                                                <img src="<?= UPLOAD_URL ?>/san_pham/<?= htmlspecialchars($item['hinh_anh']) ?>" alt="" class="w-10 h-10 object-cover rounded-lg border">
                                            <?php else: ?>
                                                <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center text-gray-400"><i class="fas fa-image"></i></div>
                                            <?php endif; ?>
                                            <span class="font-medium"><?= htmlspecialchars($item['ten_san_pham']) ?></span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 text-right">
                                        <span class="inline-block bg-blue-100 text-blue-800 font-bold px-3 py-1 rounded-full text-xs"><?= number_format($item['so_luong_ban']) ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <script>
            const ctxSP = document.getElementById('bieuDoSP').getContext('2d');
            new Chart(ctxSP, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($nhan_sp) ?>,
                    datasets: [{
                        label: 'Số lượng bán',
                        data: <?= json_encode($dl_sp) ?>,
                        backgroundColor: <?= json_encode(array_slice($mau_sp, 0, count($dl_sp))) ?>,
                        borderRadius: 6,
                        borderWidth: 0
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    plugins: { legend: { display: false } },
                    scales: {
                        x: { grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { stepSize: 1 } },
                        y: { grid: { display: false } }
                    }
                }
            });
            </script>

        <?php else: ?>
            <div class="bg-white rounded-xl shadow-sm border p-12 text-center">
                <div class="text-gray-300 mb-4">
                    <i class="fas fa-chart-bar text-6xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-500 mb-2">Chưa có dữ liệu thống kê</h3>
                <p class="text-gray-400">Chọn khoảng thời gian và loại thống kê, sau đó nhấn "Xem thống kê" để xem kết quả.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
