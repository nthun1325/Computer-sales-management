<?php
/**
 * Giới thiệu
 */
?>
<section class="max-w-4xl mx-auto px-4 py-10">
    <!-- Hero -->
    <div class="bg-gradient-to-br from-blue-600/20 to-indigo-600/20 rounded-2xl border border-blue-500/10 p-8 md:p-12 mb-8 text-center">
        <div class="w-20 h-20 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center mx-auto mb-5 shadow-xl shadow-blue-500/25">
            <i class="fas fa-microchip text-white text-3xl"></i>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-white mb-3"><?= TEN_TRANG ?></h1>
        <p class="text-slate-400 max-w-xl mx-auto leading-relaxed">Hệ thống cung cấp máy tính, laptop và phụ kiện công nghệ chính hãng hàng đầu Việt Nam. Uy tín — Chất lượng — Giá tốt.</p>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-5 text-center">
            <div class="text-3xl font-extrabold text-blue-400 mb-1">10+</div>
            <p class="text-slate-400 text-sm">Năm kinh nghiệm</p>
        </div>
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-5 text-center">
            <div class="text-3xl font-extrabold text-emerald-400 mb-1">50K+</div>
            <p class="text-slate-400 text-sm">Khách hàng</p>
        </div>
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-5 text-center">
            <div class="text-3xl font-extrabold text-amber-400 mb-1">5K+</div>
            <p class="text-slate-400 text-sm">Sản phẩm</p>
        </div>
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-5 text-center">
            <div class="text-3xl font-extrabold text-purple-400 mb-1">15</div>
            <p class="text-slate-400 text-sm">Chi nhánh</p>
        </div>
    </div>

    <!-- About -->
    <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 overflow-hidden mb-8">
        <div class="px-8 py-8 space-y-6 text-slate-300 text-sm leading-relaxed">
            <div>
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <i class="fas fa-bullseye text-blue-400"></i> Về chúng tôi
                </h2>
                <p class="text-slate-400"><?= TEN_TRANG ?> được thành lập với sứ mệnh mang đến cho khách hàng những sản phẩm công nghệ chính hãng với giá cả hợp lý nhất. Chúng tôi là đối tác chính thức của các thương hiệu lớn như ASUS, Dell, HP, Lenovo, MSI, Acer và nhiều thương hiệu khác.</p>
            </div>

            <div>
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <i class="fas fa-star text-amber-400"></i> Tại sao chọn chúng tôi?
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-blue-500/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-certificate text-blue-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">100% Chính hãng</p>
                            <p class="text-slate-500 text-xs">Cam kết hàng chính hãng, đầy đủ giấy tờ</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-tags text-emerald-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Giá tốt nhất</p>
                            <p class="text-slate-500 text-xs">Hoàn tiền chênh lệch nếu mua đắt hơn</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-amber-500/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-headset text-amber-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Hỗ trợ 24/7</p>
                            <p class="text-slate-500 text-xs">Đội ngũ tư vấn sẵn sàng hỗ trợ</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-9 h-9 rounded-lg bg-purple-500/10 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-truck-fast text-purple-400 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium">Giao hàng nhanh</p>
                            <p class="text-slate-500 text-xs">Giao nhanh 2h nội thành, 1-3 ngày toàn quốc</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Map / Contact -->
    <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-8">
        <h2 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
            <i class="fas fa-map-location-dot text-blue-400"></i> Địa chỉ cửa hàng
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4 text-sm">
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-store text-blue-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-white font-medium">Chi nhánh chính</p>
                        <p class="text-slate-400 text-xs">123 Đường ABC, Quận 1, TP. Hồ Chí Minh</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clock text-amber-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-white font-medium">Giờ mở cửa</p>
                        <p class="text-slate-400 text-xs">8:00 - 21:00 | Thứ 2 - Chủ nhật</p>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-phone text-emerald-400 text-xs"></i>
                    </div>
                    <div>
                        <p class="text-white font-medium">0395 708 990</p>
                        <p class="text-slate-400 text-xs">Hotline hỗ trợ</p>
                    </div>
                </div>
            </div>
            <div class="bg-slate-800/50 rounded-xl h-48 flex items-center justify-center border border-slate-700/50">
                <div class="text-center text-slate-500">
                    <i class="fas fa-map text-3xl mb-2"></i>
                    <p class="text-xs">Bản đồ cửa hàng</p>
                </div>
            </div>
        </div>
    </div>
</section>
