</main>

<!-- Footer -->
<footer class="bg-[#020617] text-slate-400 mt-12 relative overflow-hidden">
    <!-- Decorative background -->
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-blue-500/5 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-indigo-500/5 rounded-full blur-3xl"></div>
    </div>

    <!-- Newsletter -->
    <div class="relative border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 py-10">
            <div class="bg-gradient-to-r from-blue-600/10 to-indigo-600/10 border border-blue-500/10 rounded-2xl p-8 flex flex-col md:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/20 flex-shrink-0">
                        <i class="fas fa-paper-plane text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-white text-lg font-bold">Đăng ký nhận tin</h3>
                        <p class="text-slate-400 text-sm">Nhận thông báo ưu đãi & sản phẩm mới nhất</p>
                    </div>
                </div>
                <div class="flex w-full md:w-auto">
                    <input type="email" placeholder="Nhập email của bạn..." class="w-full md:w-72 px-4 py-3 bg-slate-800/80 border border-slate-700 rounded-l-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-blue-500 transition">
                    <button class="px-6 py-3 bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold rounded-r-xl hover:from-blue-600 hover:to-indigo-700 transition-all text-sm whitespace-nowrap">
                        Đăng ký
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main footer -->
    <div class="relative max-w-7xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10">
            <!-- Giới thiệu -->
            <div class="lg:col-span-4">
                <div class="flex items-center gap-2.5 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/20">
                        <i class="fas fa-microchip text-white text-base"></i>
                    </div>
                    <div>
                        <h3 class="text-white text-lg font-extrabold leading-tight"><?= TEN_TRANG ?></h3>
                        <span class="text-[10px] text-slate-500 font-medium tracking-wider uppercase">Technology Store</span>
                    </div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400 mb-5">Chuyên cung cấp máy tính, laptop và phụ kiện chính hãng với giá tốt nhất thị trường. Cam kết sản phẩm chính hãng 100%.</p>
                <div class="flex gap-2.5">
                    <a href="#" class="w-9 h-9 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-blue-600 hover:shadow-lg hover:shadow-blue-600/25 transition-all duration-300 text-slate-400 hover:text-white">
                        <i class="fab fa-facebook-f text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-red-600 hover:shadow-lg hover:shadow-red-600/25 transition-all duration-300 text-slate-400 hover:text-white">
                        <i class="fab fa-youtube text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-pink-600 hover:shadow-lg hover:shadow-pink-600/25 transition-all duration-300 text-slate-400 hover:text-white">
                        <i class="fab fa-instagram text-sm"></i>
                    </a>
                    <a href="#" class="w-9 h-9 bg-slate-800 rounded-lg flex items-center justify-center hover:bg-sky-500 hover:shadow-lg hover:shadow-sky-500/25 transition-all duration-300 text-slate-400 hover:text-white">
                        <i class="fab fa-tiktok text-sm"></i>
                    </a>
                </div>
            </div>

            <!-- Liên kết nhanh -->
            <div class="lg:col-span-2">
                <h4 class="text-white font-bold mb-5 text-sm uppercase tracking-wider">Liên kết</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Trang chủ</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Sản phẩm</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=gioi-thieu" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Giới thiệu</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=lien-he" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Liên hệ</a></li>
                </ul>
            </div>

            <!-- Chính sách -->
            <div class="lg:col-span-3">
                <h4 class="text-white font-bold mb-5 text-sm uppercase tracking-wider">Chính sách</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chinh-sach-bao-hanh" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Chính sách bảo hành</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chinh-sach-doi-tra" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Chính sách đổi trả</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chinh-sach-van-chuyen" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Chính sách vận chuyển</a></li>
                    <li><a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=chinh-sach-bao-mat" class="hover:text-white hover:pl-1 transition-all duration-200 flex items-center gap-2"><i class="fas fa-chevron-right text-[8px] text-blue-500"></i>Chính sách bảo mật</a></li>
                </ul>
            </div>

            <!-- Liên hệ -->
            <div class="lg:col-span-3">
                <h4 class="text-white font-bold mb-5 text-sm uppercase tracking-wider">Liên hệ</h4>
                <ul class="space-y-4 text-sm">
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <i class="fas fa-map-marker-alt text-blue-400 text-xs"></i>
                        </div>
                        <span>123 Đường ABC, Quận 1,<br>TP. Hồ Chí Minh</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-phone text-blue-400 text-xs"></i>
                        </div>
                        <div>
                            <span class="text-white font-medium">0395 708 990</span>
                            <p class="text-[11px] text-slate-500">Hotline hỗ trợ</p>
                        </div>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-blue-400 text-xs"></i>
                        </div>
                        <span>nthun130225@gmail.com</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-clock text-blue-400 text-xs"></i>
                        </div>
                        <div>
                            <span class="text-white font-medium">8:00 - 21:00</span>
                            <p class="text-[11px] text-slate-500">Thứ 2 - Chủ nhật</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="relative border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-xs text-slate-500">&copy; <?= date('Y') ?> <?= TEN_TRANG ?>. All rights reserved.</p>
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span>Thanh toán:</span>
                    <div class="flex gap-1.5">
                        <div class="w-9 h-6 bg-slate-800 rounded flex items-center justify-center"><i class="fab fa-cc-visa text-slate-400 text-sm"></i></div>
                        <div class="w-9 h-6 bg-slate-800 rounded flex items-center justify-center"><i class="fab fa-cc-mastercard text-slate-400 text-sm"></i></div>
                        <div class="w-9 h-6 bg-slate-800 rounded flex items-center justify-center"><i class="fas fa-qrcode text-slate-400 text-[10px]"></i></div>
                        <div class="w-9 h-6 bg-slate-800 rounded flex items-center justify-center"><i class="fas fa-money-bill text-slate-400 text-[10px]"></i></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Hide loader when page is ready -->
<script>
window.addEventListener('load', function() {
    var loader = document.getElementById('pageLoader');
    if (loader) { loader.classList.add('loaded'); setTimeout(function(){ loader.remove(); }, 600); }
});
</script>

<!-- Scroll Animation Observer -->
<script>
(function() {
    var els = document.querySelectorAll('[data-scroll], [data-scroll-children]');
    if (!els.length) return;

    var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            }
        });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

    els.forEach(function(el) { observer.observe(el); });
})();
</script>

<!-- AI Chatbot Widget -->
<div id="chatbot" style="position:fixed;bottom:24px;right:24px;z-index:9990;font-family:Inter,system-ui,sans-serif;">
    <!-- Chat Window -->
    <div id="chatWindow" style="display:none;width:380px;max-width:calc(100vw - 32px);height:520px;max-height:calc(100vh - 100px);background:#0f172a;border:1px solid rgba(51,65,85,0.6);border-radius:20px;box-shadow:0 25px 60px rgba(0,0,0,0.5);flex-direction:column;overflow:hidden;">
        <!-- Header -->
        <div style="padding:16px 20px;background:linear-gradient(135deg,#2563eb,#6366f1);display:flex;align-items:center;justify-content:space-between;flex-shrink:0;">
            <div style="display:flex;align-items:center;gap:10px;">
                <div style="width:38px;height:38px;background:rgba(255,255,255,0.2);border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-robot" style="color:#fff;font-size:16px;"></i>
                </div>
                <div>
                    <div style="color:#fff;font-weight:700;font-size:14px;">Trợ lý AI</div>
                    <div style="color:rgba(255,255,255,0.7);font-size:11px;display:flex;align-items:center;gap:4px;">
                        <span style="width:6px;height:6px;background:#4ade80;border-radius:50%;display:inline-block;"></span> Đang hoạt động
                    </div>
                </div>
            </div>
            <button onclick="toggleChat()" style="width:32px;height:32px;background:rgba(255,255,255,0.15);border:none;border-radius:8px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:14px;transition:background 0.2s;" onmouseover="this.style.background='rgba(255,255,255,0.25)'" onmouseout="this.style.background='rgba(255,255,255,0.15)'">
                <i class="fas fa-xmark"></i>
            </button>
        </div>

        <!-- Messages -->
        <div id="chatMessages" style="flex:1;overflow-y:auto;padding:16px;display:flex;flex-direction:column;gap:12px;scrollbar-width:thin;scrollbar-color:rgba(148,163,184,0.2) transparent;">
        </div>

        <!-- Quick buttons -->
        <div id="quickBtns" style="padding:0 16px 8px;display:flex;flex-wrap:wrap;gap:6px;flex-shrink:0;">
        </div>

        <!-- Input -->
        <div style="padding:12px 16px;border-top:1px solid rgba(51,65,85,0.5);flex-shrink:0;display:flex;gap:8px;align-items:center;">
            <input type="text" id="chatInput" placeholder="Nhập câu hỏi..." 
                   style="flex:1;background:#1e293b;border:1px solid rgba(51,65,85,0.6);border-radius:12px;padding:10px 14px;color:#e2e8f0;font-size:13px;outline:none;transition:border 0.2s;"
                   onfocus="this.style.borderColor='#3b82f6'" onblur="this.style.borderColor='rgba(51,65,85,0.6)'"
                   onkeydown="if(event.key==='Enter')sendChat()">
            <button onclick="sendChat()" style="width:40px;height:40px;background:linear-gradient(135deg,#2563eb,#6366f1);border:none;border-radius:12px;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;transition:transform 0.15s,box-shadow 0.15s;" onmouseover="this.style.transform='scale(1.05)';this.style.boxShadow='0 4px 15px rgba(37,99,235,0.4)'" onmouseout="this.style.transform='scale(1)';this.style.boxShadow='none'">
                <i class="fas fa-paper-plane" style="font-size:13px;"></i>
            </button>
        </div>
    </div>

    <!-- Float Button -->
    <button id="chatToggle" onclick="toggleChat()" style="width:60px;height:60px;background:linear-gradient(135deg,#2563eb,#6366f1);border:none;border-radius:50%;color:#fff;cursor:pointer;box-shadow:0 8px 30px rgba(37,99,235,0.4);display:flex;align-items:center;justify-content:center;transition:transform 0.3s,box-shadow 0.3s;position:relative;" onmouseover="this.style.transform='scale(1.1)';this.style.boxShadow='0 12px 40px rgba(37,99,235,0.5)'" onmouseout="this.style.transform='scale(1)';this.style.boxShadow='0 8px 30px rgba(37,99,235,0.4)'">
        <i class="fas fa-comments" style="font-size:24px;" id="chatBtnIcon"></i>
        <span style="position:absolute;top:-2px;right:-2px;width:14px;height:14px;background:#4ade80;border-radius:50%;border:2px solid #0f172a;"></span>
    </button>
</div>

<script>
(function(){
    var isOpen = false;
    var hasGreeted = false;

    // Dữ liệu FAQ cho chatbot
    var faq = [
        { keys: ['laptop','máy tính xách tay','notebook'], answer: 'Chúng tôi có đa dạng laptop từ văn phòng đến gaming, thương hiệu ASUS, Dell, HP, Lenovo, MSI, Acer. Bạn cần tư vấn cho nhu cầu nào? (Học tập, văn phòng, gaming, đồ hoạ...)' },
        { keys: ['gaming','chơi game','game'], answer: 'Dòng laptop gaming bán chạy:\n• ASUS TUF Gaming - từ 18 triệu\n• MSI Gaming - từ 22 triệu\n• Lenovo Legion - từ 25 triệu\nTất cả được bảo hành 24 tháng chính hãng!' },
        { keys: ['văn phòng','học tập','sinh viên','học sinh'], answer: 'Laptop phù hợp cho học tập & văn phòng:\n• HP 15s - từ 10 triệu\n• Lenovo IdeaPad - từ 11 triệu\n• Dell Inspiron - từ 12 triệu\nNhẹ, pin trâu, chạy Office & trình duyệt mượt!' },
        { keys: ['pc','máy bàn','desktop','case'], answer: 'PC để bàn với nhiều cấu hình:\n• PC Văn phòng: từ 6 triệu\n• PC Gaming: từ 15 triệu\n• PC Đồ hoạ: từ 20 triệu\nHỗ trợ build theo yêu cầu!' },
        { keys: ['giá','bao nhiêu','rẻ','đắt','mắc','tầm giá','ngân sách','budget'], answer: 'Bạn cho mình biết ngân sách và nhu cầu sử dụng, mình sẽ tư vấn sản phẩm phù hợp nhất nhé! Ví dụ: "Laptop gaming tầm 20 triệu" hoặc "PC văn phòng 10 triệu".' },
        { keys: ['bảo hành','warranty','lỗi','hỏng','sửa'], answer: 'Chính sách bảo hành:\n• Laptop & PC: 24 tháng\n• Màn hình: 24 tháng\n• Chuột, bàn phím: 12 tháng\n• Đổi mới 1:1 trong 7 ngày nếu lỗi NSX\nLiên hệ 0395 708 990 để được hỗ trợ!' },
        { keys: ['đổi trả','trả hàng','hoàn tiền','return'], answer: 'Đổi trả trong 15 ngày nếu sản phẩm chưa sử dụng, còn nguyên hộp. Đổi mới 1:1 trong 7 ngày nếu lỗi nhà sản xuất. Hoàn tiền 100% nếu không có sản phẩm thay thế!' },
        { keys: ['ship','giao hàng','vận chuyển','phí ship','freeship'], answer: 'Vận chuyển:\n• Nội thành HCM: 1-2h, MIỄN PHÍ\n• Ngoại thành: 2-4h, 20.000đ\n• Tỉnh khác: 1-5 ngày, 30-50.000đ\n🎁 FREE SHIP cho đơn từ 5 triệu!' },
        { keys: ['thanh toán','trả góp','payment','cod'], answer: 'Phương thức thanh toán:\n• COD - Thanh toán khi nhận hàng\n• Chuyển khoản ngân hàng\n• QR Code (VNPay, MoMo, ZaloPay)\n• Trả góp 0% qua thẻ tín dụng' },
        { keys: ['khuyến mãi','giảm giá','sale','ưu đãi','flash'], answer: 'Ưu đãi đang có:\n• Flash Sale cuối tuần giảm đến 30%\n• Mua laptop tặng balo + chuột\n• Trả góp 0% lãi suất\nXem ngay tại trang Sản phẩm!' },
        { keys: ['chuột','mouse','bàn phím','keyboard','tai nghe','headphone','headset','phụ kiện'], answer: 'Phụ kiện chính hãng:\n• Chuột: Logitech, Razer - từ 200K\n• Bàn phím: Corsair, Razer - từ 500K\n• Tai nghe: HyperX, SteelSeries - từ 400K\n• Màn hình: Samsung, Dell - từ 3 triệu\nBảo hành 12 tháng!' },
        { keys: ['màn hình','monitor','display'], answer: 'Màn hình bán chạy:\n• Văn phòng 24" Full HD: từ 3 triệu\n• Gaming 27" 144Hz: từ 5 triệu\n• Đồ hoạ 27" 4K: từ 8 triệu\nThương hiệu: Samsung, Dell, LG, ASUS. Bảo hành 24 tháng!' },
        { keys: ['cửa hàng','địa chỉ','ở đâu','showroom'], answer: '📍 Địa chỉ: 123 Đường ABC, Quận 1, TP. Hồ Chí Minh\n⏰ Giờ mở cửa: 8:00 - 21:00 (T2 - CN)\n📞 Hotline: 0395 708 990\nHẹn gặp bạn tại cửa hàng!' },
        { keys: ['xin chào','hello','hi','hey','chào'], answer: 'Xin chào! 👋 Mình là trợ lý AI của ' + '<?= TEN_TRANG ?>' + '. Mình có thể giúp bạn:\n• Tư vấn chọn laptop, PC\n• Thông tin bảo hành, đổi trả\n• Hỗ trợ đặt hàng\nBạn cần hỗ trợ gì ạ?' },
        { keys: ['cảm ơn','thanks','thank','tks'], answer: 'Không có gì ạ! 😊 Nếu cần thêm hỗ trợ, cứ nhắn cho mình nhé. Chúc bạn mua sắm vui vẻ!' },
        { keys: ['tư vấn','chọn','nên mua','recommend','gợi ý'], answer: 'Để tư vấn chính xác, bạn cho mình biết:\n1. Nhu cầu sử dụng? (Học tập, gaming, đồ hoạ...)\n2. Ngân sách dự kiến?\n3. Ưu tiên: nhẹ/pin trâu hay hiệu năng cao?\nMình sẽ gợi ý sản phẩm phù hợp nhất!' },
    ];

    var quickButtons = [
        { text: '💻 Tư vấn laptop', msg: 'Tư vấn mua laptop' },
        { text: '🖥️ PC Gaming', msg: 'PC gaming giá tốt' },
        { text: '🛡️ Bảo hành', msg: 'Chính sách bảo hành' },
        { text: '🚚 Vận chuyển', msg: 'Phí vận chuyển' },
        { text: '💰 Khuyến mãi', msg: 'Ưu đãi đang có' },
    ];

    function toggleChat() {
        isOpen = !isOpen;
        var win = document.getElementById('chatWindow');
        var btn = document.getElementById('chatToggle');
        if (isOpen) {
            win.style.display = 'flex';
            win.style.animation = 'chatSlideUp 0.35s ease';
            btn.style.display = 'none';
            if (!hasGreeted) { greet(); hasGreeted = true; }
            setTimeout(function(){ document.getElementById('chatInput').focus(); }, 100);
        } else {
            win.style.animation = 'chatSlideDown 0.3s ease forwards';
            setTimeout(function(){ win.style.display = 'none'; btn.style.display = 'flex'; }, 280);
        }
    }
    window.toggleChat = toggleChat;

    function greet() {
        addMsg('bot', 'Xin chào! 👋 Mình là trợ lý AI tư vấn sản phẩm. Mình có thể giúp bạn chọn laptop, PC, phụ kiện phù hợp nhất.\n\nBạn cần hỗ trợ gì ạ?');
        showQuickBtns();
    }

    function showQuickBtns() {
        var c = document.getElementById('quickBtns');
        c.innerHTML = '';
        quickButtons.forEach(function(b) {
            var el = document.createElement('button');
            el.textContent = b.text;
            el.style.cssText = 'background:#1e293b;border:1px solid rgba(51,65,85,0.6);color:#94a3b8;padding:6px 12px;border-radius:20px;font-size:11px;cursor:pointer;transition:all 0.2s;white-space:nowrap;';
            el.onmouseover = function(){ this.style.borderColor='#3b82f6'; this.style.color='#93c5fd'; };
            el.onmouseout = function(){ this.style.borderColor='rgba(51,65,85,0.6)'; this.style.color='#94a3b8'; };
            el.onclick = function(){ sendMsg(b.msg); };
            c.appendChild(el);
        });
    }

    function addMsg(role, text) {
        var c = document.getElementById('chatMessages');
        var div = document.createElement('div');
        div.style.cssText = 'display:flex;gap:8px;' + (role === 'user' ? 'flex-direction:row-reverse;' : '');

        var avatar = document.createElement('div');
        avatar.style.cssText = 'width:30px;height:30px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:12px;' + 
            (role === 'bot' ? 'background:linear-gradient(135deg,#2563eb,#6366f1);color:#fff;' : 'background:#334155;color:#94a3b8;');
        avatar.innerHTML = role === 'bot' ? '<i class="fas fa-robot"></i>' : '<i class="fas fa-user"></i>';

        var bubble = document.createElement('div');
        bubble.style.cssText = 'max-width:80%;padding:10px 14px;border-radius:14px;font-size:13px;line-height:1.6;white-space:pre-wrap;word-break:break-word;' +
            (role === 'bot' ? 'background:#1e293b;color:#cbd5e1;border-bottom-left-radius:4px;' : 'background:linear-gradient(135deg,#2563eb,#4f46e5);color:#fff;border-bottom-right-radius:4px;');
        bubble.textContent = text;
        bubble.style.animation = 'chatMsgIn 0.3s ease';

        div.appendChild(avatar);
        div.appendChild(bubble);
        c.appendChild(div);
        c.scrollTop = c.scrollHeight;
    }

    function findAnswer(msg) {
        var lower = msg.toLowerCase().normalize('NFC');
        var best = null; var bestScore = 0;
        for (var i = 0; i < faq.length; i++) {
            var score = 0;
            for (var j = 0; j < faq[i].keys.length; j++) {
                if (lower.indexOf(faq[i].keys[j]) !== -1) score++;
            }
            if (score > bestScore) { bestScore = score; best = faq[i]; }
        }
        return best ? best.answer : 'Cảm ơn bạn đã hỏi! Mình chưa có thông tin chính xác về vấn đề này. Bạn có thể:\n• Gọi hotline: 0395 708 990\n• Email: nthun130225@gmail.com\n• Hoặc thử hỏi về: laptop, PC, phụ kiện, bảo hành, vận chuyển...';
    }

    function sendMsg(text) {
        if (!text || !text.trim()) return;
        addMsg('user', text.trim());
        document.getElementById('quickBtns').innerHTML = '';

        // Typing indicator
        var c = document.getElementById('chatMessages');
        var typing = document.createElement('div');
        typing.id = 'typingIndicator';
        typing.style.cssText = 'display:flex;gap:8px;';
        typing.innerHTML = '<div style="width:30px;height:30px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#6366f1);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><i class="fas fa-robot" style="color:#fff;font-size:12px;"></i></div><div style="background:#1e293b;padding:10px 14px;border-radius:14px;border-bottom-left-radius:4px;display:flex;gap:4px;align-items:center;"><span class="typing-dot" style="width:6px;height:6px;background:#475569;border-radius:50%;animation:typingBounce 1.2s infinite;"></span><span class="typing-dot" style="width:6px;height:6px;background:#475569;border-radius:50%;animation:typingBounce 1.2s infinite 0.2s;"></span><span class="typing-dot" style="width:6px;height:6px;background:#475569;border-radius:50%;animation:typingBounce 1.2s infinite 0.4s;"></span></div>';
        c.appendChild(typing);
        c.scrollTop = c.scrollHeight;

        setTimeout(function() {
            var t = document.getElementById('typingIndicator');
            if (t) t.remove();
            var answer = findAnswer(text);
            addMsg('bot', answer);
            showQuickBtns();
        }, 600 + Math.random() * 800);
    }
    window.sendChat = function() {
        var input = document.getElementById('chatInput');
        sendMsg(input.value);
        input.value = '';
    };
})();
</script>
<style>
@keyframes chatSlideUp { from { opacity:0; transform:translateY(20px) scale(0.95); } to { opacity:1; transform:translateY(0) scale(1); } }
@keyframes chatSlideDown { from { opacity:1; transform:translateY(0) scale(1); } to { opacity:0; transform:translateY(20px) scale(0.95); } }
@keyframes chatMsgIn { from { opacity:0; transform:translateY(8px); } to { opacity:1; transform:translateY(0); } }
@keyframes typingBounce { 0%,60%,100% { transform:translateY(0); } 30% { transform:translateY(-4px); } }
</style>

<script>
document.addEventListener('copy', function(e){ e.preventDefault(); });
document.addEventListener('cut', function(e){ e.preventDefault(); });
document.addEventListener('contextmenu', function(e){ e.preventDefault(); });
document.addEventListener('keydown', function(e){
    if(e.key==='F12') e.preventDefault();
    if(e.ctrlKey && e.shiftKey && (e.key==='I'||e.key==='J'||e.key==='C')) e.preventDefault();
    if(e.ctrlKey && e.key==='u') e.preventDefault();
});
</script>
</body>
</html>
