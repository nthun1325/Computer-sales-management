<?php
/**
 * Chính sách vận chuyển
 */
?>
<section class="max-w-4xl mx-auto px-4 py-10">
    <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-amber-600/20 to-orange-600/20 border-b border-slate-700/50 px-8 py-8">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-500 to-orange-600 flex items-center justify-center shadow-lg shadow-amber-500/20">
                    <i class="fas fa-truck-fast text-white text-xl"></i>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-white">Chính sách vận chuyển</h1>
                    <p class="text-slate-400 text-sm mt-0.5">Giao hàng nhanh chóng, an toàn trên toàn quốc</p>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="px-8 py-8 space-y-8 text-slate-300 text-sm leading-relaxed">
            <div>
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center text-amber-400 text-xs">1</span>
                    Phí vận chuyển
                </h2>
                <div class="ml-9 overflow-hidden rounded-xl border border-slate-700/50">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-800/50">
                            <tr>
                                <th class="text-left px-4 py-3 text-slate-300 font-semibold">Khu vực</th>
                                <th class="text-center px-4 py-3 text-slate-300 font-semibold">Thời gian</th>
                                <th class="text-right px-4 py-3 text-slate-300 font-semibold">Phí ship</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/50">
                            <tr>
                                <td class="px-4 py-3">Nội thành TP.HCM</td>
                                <td class="px-4 py-3 text-center">1 - 2 giờ</td>
                                <td class="px-4 py-3 text-right text-emerald-400 font-semibold">Miễn phí</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Ngoại thành TP.HCM</td>
                                <td class="px-4 py-3 text-center">2 - 4 giờ</td>
                                <td class="px-4 py-3 text-right text-white font-medium">20.000đ</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Tỉnh lân cận</td>
                                <td class="px-4 py-3 text-center">1 - 2 ngày</td>
                                <td class="px-4 py-3 text-right text-white font-medium">30.000đ</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-3">Tỉnh xa / miền khác</td>
                                <td class="px-4 py-3 text-center">3 - 5 ngày</td>
                                <td class="px-4 py-3 text-right text-white font-medium">50.000đ</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center text-amber-400 text-xs">2</span>
                    Miễn phí vận chuyển
                </h2>
                <div class="ml-9 bg-gradient-to-r from-emerald-500/5 to-teal-500/5 border border-emerald-500/10 rounded-xl p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <i class="fas fa-gift text-emerald-400"></i>
                        <span class="text-white font-semibold">Freeship cho đơn từ 5.000.000đ</span>
                    </div>
                    <ul class="space-y-1.5 text-slate-400 text-sm ml-7">
                        <li>• Áp dụng toàn quốc cho đơn hàng từ 5 triệu đồng</li>
                        <li>• Tự động áp dụng khi thanh toán, không cần mã</li>
                        <li>• Không giới hạn số lần sử dụng</li>
                    </ul>
                </div>
            </div>

            <div>
                <h2 class="text-lg font-bold text-white mb-3 flex items-center gap-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-500/10 flex items-center justify-center text-amber-400 text-xs">3</span>
                    Đối tác vận chuyển
                </h2>
                <div class="ml-9 grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <div class="bg-slate-800/50 rounded-xl p-4 text-center border border-slate-700/50">
                        <i class="fas fa-truck text-amber-400 text-xl mb-2"></i>
                        <p class="text-white text-sm font-medium">Giao hàng nhanh</p>
                    </div>
                    <div class="bg-slate-800/50 rounded-xl p-4 text-center border border-slate-700/50">
                        <i class="fas fa-shipping-fast text-blue-400 text-xl mb-2"></i>
                        <p class="text-white text-sm font-medium">J&T Express</p>
                    </div>
                    <div class="bg-slate-800/50 rounded-xl p-4 text-center border border-slate-700/50">
                        <i class="fas fa-box text-emerald-400 text-xl mb-2"></i>
                        <p class="text-white text-sm font-medium">Viettel Post</p>
                    </div>
                    <div class="bg-slate-800/50 rounded-xl p-4 text-center border border-slate-700/50">
                        <i class="fas fa-motorcycle text-rose-400 text-xl mb-2"></i>
                        <p class="text-white text-sm font-medium">Grab / Be</p>
                    </div>
                </div>
            </div>

            <div class="bg-amber-500/5 border border-amber-500/10 rounded-xl p-5">
                <div class="flex items-start gap-3">
                    <i class="fas fa-circle-info text-amber-400 mt-0.5"></i>
                    <p class="text-slate-400">Thời gian giao hàng có thể thay đổi tùy theo điều kiện thời tiết và khu vực. Liên hệ <strong class="text-white">0395 708 990</strong> để được hỗ trợ.</p>
                </div>
            </div>
        </div>
    </div>
</section>
