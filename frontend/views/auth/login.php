<?php
/**
 * Đăng nhập
 * Biến: $loi (nếu có)
 */
?>

<div class="min-h-[80vh] flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-xl overflow-hidden flex animate-fade-in">
        
        <!-- Panel trái - Minh họa -->
        <div class="hidden md:flex md:w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 relative overflow-hidden">
            <!-- Hình trang trí -->
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-10 left-10 w-40 h-40 border-4 border-white rounded-full"></div>
                <div class="absolute bottom-20 right-5 w-60 h-60 border-4 border-white rounded-full"></div>
                <div class="absolute top-1/2 left-1/3 w-20 h-20 border-4 border-white rounded-full"></div>
            </div>
            <div class="relative z-10 flex flex-col justify-center items-center text-white p-10 text-center">
                <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center mb-8 backdrop-blur-sm">
                    <i class="fas fa-laptop text-5xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Chào mừng trở lại!</h2>
                <p class="text-blue-100 text-sm leading-relaxed mb-8 max-w-xs">
                    Đăng nhập để trải nghiệm mua sắm máy tính với hàng ngàn sản phẩm chính hãng, giá tốt nhất thị trường.
                </p>
                <div class="flex items-center gap-6 text-blue-200 text-sm">
                    <div class="flex flex-col items-center">
                        <i class="fas fa-shield-alt text-2xl mb-2"></i>
                        <span>Bảo mật</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i class="fas fa-shipping-fast text-2xl mb-2"></i>
                        <span>Giao nhanh</span>
                    </div>
                    <div class="flex flex-col items-center">
                        <i class="fas fa-headset text-2xl mb-2"></i>
                        <span>Hỗ trợ 24/7</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel phải - Form đăng nhập -->
        <div class="w-full md:w-1/2 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
            <div class="md:hidden flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-laptop text-2xl text-white"></i>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 mb-1">Đăng nhập</h1>
            <p class="text-gray-400 text-sm mb-8">Nhập thông tin tài khoản của bạn</p>

            <?php if (!empty($loi)): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl mb-5 flex items-start gap-2 animate-fade-in">
                <i class="fas fa-exclamation-triangle mt-0.5"></i>
                <span><?= is_array($loi) ? implode('<br>', $loi) : $loi ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-nhap" class="space-y-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Email</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                            <i class="fas fa-envelope"></i>
                        </span>
                        <input type="email" name="email" required
                               value="<?= $_POST['email'] ?? '' ?>"
                               placeholder="you@example.com"
                               class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Mật khẩu</label>
                    <div class="relative group">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                            <i class="fas fa-lock"></i>
                        </span>
                        <input type="password" name="mat_khau" id="mat_khau_dn" required
                               placeholder="••••••••"
                               class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                        <button type="button" onclick="togglePassword('mat_khau_dn', this)"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="ghi_nho" class="w-4 h-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-gray-500">Ghi nhớ đăng nhập</span>
                    </label>
                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium hover:underline">Quên mật khẩu?</a>
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3.5 rounded-xl font-semibold 
                               hover:from-blue-700 hover:to-indigo-700 transition-all duration-200 
                               shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 
                               transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-sign-in-alt mr-2"></i> Đăng nhập
                </button>
            </form>

            <div class="my-6 flex items-center gap-3">
                <div class="flex-1 h-px bg-gray-200"></div>
                <span class="text-xs text-gray-400 uppercase tracking-wider">hoặc</span>
                <div class="flex-1 h-px bg-gray-200"></div>
            </div>

            <div class="flex gap-3">
                <button class="flex-1 flex items-center justify-center gap-2 border-2 border-gray-200 py-2.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium text-gray-600">
                    <i class="fab fa-google text-red-500"></i> Google
                </button>
                <button class="flex-1 flex items-center justify-center gap-2 border-2 border-gray-200 py-2.5 rounded-xl hover:bg-gray-50 hover:border-gray-300 transition-all text-sm font-medium text-gray-600">
                    <i class="fab fa-facebook text-blue-600"></i> Facebook
                </button>
            </div>

            <p class="text-center text-sm text-gray-500 mt-6">
                Chưa có tài khoản?
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-ky" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">Đăng ký ngay</a>
            </p>
        </div>
    </div>
</div>

<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const icon = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
