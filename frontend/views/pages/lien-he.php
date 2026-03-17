<?php
/**
 * Liên hệ
 */
?>
<section class="max-w-4xl mx-auto px-4 py-10">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-extrabold text-white mb-2">Liên hệ với chúng tôi</h1>
        <p class="text-slate-400">Chúng tôi luôn sẵn sàng hỗ trợ bạn. Hãy để lại thông tin, chúng tôi sẽ phản hồi sớm nhất!</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-6 text-center hover:border-blue-500/30 transition">
            <div class="w-14 h-14 rounded-2xl bg-blue-500/10 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-phone text-blue-400 text-xl"></i>
            </div>
            <h3 class="text-white font-bold mb-1">Điện thoại</h3>
            <p class="text-slate-400 text-sm">0395 708 990</p>
            <p class="text-slate-500 text-xs mt-1">Hỗ trợ 8:00 - 21:00</p>
        </div>
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-6 text-center hover:border-emerald-500/30 transition">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-envelope text-emerald-400 text-xl"></i>
            </div>
            <h3 class="text-white font-bold mb-1">Email</h3>
            <p class="text-slate-400 text-sm">nthun130225@gmail.com</p>
            <p class="text-slate-500 text-xs mt-1">Phản hồi trong 24h</p>
        </div>
        <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 p-6 text-center hover:border-amber-500/30 transition">
            <div class="w-14 h-14 rounded-2xl bg-amber-500/10 flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-location-dot text-amber-400 text-xl"></i>
            </div>
            <h3 class="text-white font-bold mb-1">Địa chỉ</h3>
            <p class="text-slate-400 text-sm">123 Đường ABC, Q.1</p>
            <p class="text-slate-500 text-xs mt-1">TP. Hồ Chí Minh</p>
        </div>
    </div>

    <!-- Form liên hệ -->
    <div class="bg-[#1e293b] rounded-2xl border border-slate-700/50 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600/10 to-indigo-600/10 border-b border-slate-700/50 px-8 py-6">
            <h2 class="text-lg font-bold text-white">Gửi tin nhắn cho chúng tôi</h2>
            <p class="text-slate-400 text-sm mt-0.5">Điền thông tin bên dưới, chúng tôi sẽ liên hệ lại sớm nhất</p>
        </div>
        <div class="px-8 py-8">
            <form class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Họ tên <span class="text-red-400">*</span></label>
                        <input type="text" placeholder="Nhập họ tên..." class="w-full px-4 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Email <span class="text-red-400">*</span></label>
                        <input type="email" placeholder="Nhập email..." class="w-full px-4 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Số điện thoại</label>
                    <input type="text" placeholder="Nhập số điện thoại..." class="w-full px-4 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Chủ đề</label>
                    <select class="w-full px-4 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition">
                        <option value="">Chọn chủ đề...</option>
                        <option>Tư vấn sản phẩm</option>
                        <option>Hỗ trợ kỹ thuật</option>
                        <option>Bảo hành / Đổi trả</option>
                        <option>Góp ý / Khiếu nại</option>
                        <option>Hợp tác kinh doanh</option>
                        <option>Khác</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Nội dung <span class="text-red-400">*</span></label>
                    <textarea rows="5" placeholder="Nội dung tin nhắn..." class="w-full px-4 py-2.5 bg-slate-800/80 border border-slate-700 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 transition resize-none"></textarea>
                </div>
                <button type="button" onclick="alert('Cảm ơn bạn! Chúng tôi sẽ phản hồi sớm nhất.')" class="w-full md:w-auto bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold px-8 py-3 rounded-xl hover:from-blue-600 hover:to-indigo-700 transition-all shadow-lg shadow-blue-500/20 flex items-center justify-center gap-2">
                    <i class="fas fa-paper-plane"></i> Gửi tin nhắn
                </button>
            </form>
        </div>
    </div>
</section>
