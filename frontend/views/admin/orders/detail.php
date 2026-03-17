<?php
/**
 * Chi tiết đơn hàng (admin)
 * Biến: $don_hang, $chi_tiet
 */
?>

<div class="p-6">
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-4">
        <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=don-hang" class="hover:text-primary">Đơn hàng</a>
        <i class="fas fa-chevron-right text-xs"></i>
        <span class="text-gray-800">#<?= $don_hang['ma_don'] ?></span>
    </div>

    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Đơn hàng #<?= $don_hang['ma_don'] ?></h1>
        <?= layNhanTrangThaiDon($don_hang['trang_thai']) ?>
    </div>

    <!-- Cập nhật trạng thái -->
    <div class="bg-white rounded-xl shadow-sm border p-4 mb-6">
        <form method="POST" action="<?= DUONG_DAN_TRANG ?>/admin/index.php?trang=cap-nhat-don-hang&ma=<?= $don_hang['ma_don_hang'] ?>" class="flex items-center gap-4">
            <label class="text-sm font-medium text-gray-700">Cập nhật trạng thái:</label>
            <select name="trang_thai" class="px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary">
                <option value="cho_xu_ly" <?= $don_hang['trang_thai'] === 'cho_xu_ly' ? 'selected' : '' ?>>Chờ xử lý</option>
                <option value="da_xac_nhan" <?= $don_hang['trang_thai'] === 'da_xac_nhan' ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="dang_giao" <?= $don_hang['trang_thai'] === 'dang_giao' ? 'selected' : '' ?>>Đang giao</option>
                <option value="da_giao" <?= $don_hang['trang_thai'] === 'da_giao' ? 'selected' : '' ?>>Đã giao</option>
                <option value="da_huy" <?= $don_hang['trang_thai'] === 'da_huy' ? 'selected' : '' ?>>Đã hủy</option>
            </select>
            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-lg text-sm font-semibold hover:bg-blue-700 transition">
                Cập nhật
            </button>
        </form>
    </div>

    <div class="grid md:grid-cols-2 gap-6 mb-6">
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-user mr-2 text-primary"></i>Thông tin khách hàng</h3>
            <div class="space-y-2 text-sm text-gray-600">
                <p><strong>Họ tên:</strong> <?= $don_hang['ho_ten'] ?></p>
                <p><strong>Điện thoại:</strong> <?= $don_hang['dien_thoai'] ?></p>
                <p><strong>Địa chỉ:</strong> <?= $don_hang['dia_chi'] ?></p>
                <?php if (!empty($don_hang['ghi_chu'])): ?>
                    <p><strong>Ghi chú:</strong> <?= $don_hang['ghi_chu'] ?></p>
                <?php endif; ?>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm border p-6">
            <h3 class="font-bold text-gray-800 mb-3"><i class="fas fa-info-circle mr-2 text-primary"></i>Thông tin đơn hàng</h3>
            <div class="space-y-2 text-sm text-gray-600">
                <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($don_hang['ngay_tao'])) ?></p>
                <p><strong>Thanh toán:</strong> <?= layNhanThanhToan($don_hang['phuong_thuc_thanh_toan']) ?></p>
                <p><strong>Tổng tiền:</strong> <span class="text-primary font-bold text-lg"><?= dinhDangTien($don_hang['tong_tien']) ?></span></p>
            </div>
        </div>
    </div>

    <!-- Chi tiết sản phẩm -->
    <div class="bg-white rounded-xl shadow-sm border overflow-hidden">
        <div class="px-6 py-4 border-b bg-gray-50">
            <h3 class="font-bold text-gray-800">Sản phẩm trong đơn</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50/50 text-gray-500 text-xs uppercase">
                    <tr>
                        <th class="text-left px-6 py-3">Sản phẩm</th>
                        <th class="text-right px-6 py-3">Đơn giá</th>
                        <th class="text-center px-6 py-3">Số lượng</th>
                        <th class="text-right px-6 py-3">Thành tiền</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <?php foreach ($chi_tiet as $ct): ?>
                    <tr>
                        <td class="px-6 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-gray-100 rounded flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    <?php if (!empty($ct['hinh_anh'])): ?>
                                        <img src="<?= UPLOAD_URL ?>/san_pham/<?= $ct['hinh_anh'] ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="fas fa-image text-gray-300 text-xs"></i>
                                    <?php endif; ?>
                                </div>
                                <span class="font-medium"><?= $ct['ten_san_pham'] ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-3 text-right"><?= dinhDangTien($ct['gia']) ?></td>
                        <td class="px-6 py-3 text-center"><?= $ct['so_luong'] ?></td>
                        <td class="px-6 py-3 text-right font-medium"><?= dinhDangTien($ct['gia'] * $ct['so_luong']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="3" class="px-6 py-3 text-right font-bold">Tổng cộng:</td>
                        <td class="px-6 py-3 text-right text-lg font-bold text-primary"><?= dinhDangTien($don_hang['tong_tien']) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
