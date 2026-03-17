<?php
/**
 * Đăng ký
 * Biến: $loi (nếu có)
 */
?>

<div class="min-h-[80vh] flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-xl overflow-hidden flex animate-fade-in">

        <!-- Panel trái - Minh họa -->
        <div class="hidden md:flex md:w-5/12 bg-gradient-to-br from-indigo-600 via-blue-700 to-blue-800 relative overflow-hidden">
            <!-- Hình trang trí -->
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-8 right-8 w-32 h-32 border-4 border-white rounded-full"></div>
                <div class="absolute bottom-16 left-5 w-48 h-48 border-4 border-white rounded-full"></div>
                <div class="absolute top-1/3 left-1/4 w-16 h-16 border-4 border-white rounded-full"></div>
                <div class="absolute bottom-1/3 right-1/4 w-24 h-24 border-4 border-white rounded-full"></div>
            </div>
            <div class="relative z-10 flex flex-col justify-center items-center text-white p-10 text-center">
                <div class="w-24 h-24 bg-white/20 rounded-2xl flex items-center justify-center mb-8 backdrop-blur-sm">
                    <i class="fas fa-user-plus text-5xl text-white"></i>
                </div>
                <h2 class="text-3xl font-bold mb-4">Tạo tài khoản</h2>
                <p class="text-blue-100 text-sm leading-relaxed mb-8 max-w-xs">
                    Đăng ký ngay để nhận ưu đãi độc quyền, theo dõi đơn hàng và trải nghiệm mua sắm tiện lợi hơn.
                </p>
                <div class="space-y-4 text-left w-full max-w-xs">
                    <div class="flex items-center gap-3 text-blue-100">
                        <div class="w-10 h-10 bg-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-gift text-lg"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Ưu đãi thành viên</p>
                            <p class="text-blue-200 text-xs">Giảm giá đến 20% cho thành viên mới</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-blue-100">
                        <div class="w-10 h-10 bg-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-truck text-lg"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Miễn phí vận chuyển</p>
                            <p class="text-blue-200 text-xs">Cho đơn hàng từ 500.000đ</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 text-blue-100">
                        <div class="w-10 h-10 bg-white/15 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-sync-alt text-lg"></i>
                        </div>
                        <div>
                            <p class="text-white font-medium text-sm">Đổi trả dễ dàng</p>
                            <p class="text-blue-200 text-xs">Trong vòng 30 ngày</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Panel phải - Form đăng ký -->
        <div class="w-full md:w-7/12 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
            <div class="md:hidden flex justify-center mb-6">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-plus text-2xl text-white"></i>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-800 mb-1">Đăng ký tài khoản</h1>
            <p class="text-gray-400 text-sm mb-6">Điền thông tin bên dưới để tạo tài khoản mới</p>

            <?php if (!empty($loi)): ?>
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm px-4 py-3 rounded-xl mb-5 flex items-start gap-2 animate-fade-in">
                <i class="fas fa-exclamation-triangle mt-0.5"></i>
                <span><?= is_array($loi) ? implode('<br>', $loi) : $loi ?></span>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-ky" class="space-y-4">
                <!-- Họ tên & SĐT trên 1 hàng -->
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Họ và tên</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" name="ho_ten" required
                                   value="<?= $_POST['ho_ten'] ?? '' ?>"
                                   placeholder="Nguyễn Văn A"
                                   class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Số điện thoại</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                                <i class="fas fa-phone"></i>
                            </span>
                            <input type="tel" name="dien_thoai" required
                                   value="<?= $_POST['dien_thoai'] ?? '' ?>"
                                   placeholder="0912 345 678"
                                   class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                        </div>
                    </div>
                </div>

                <!-- Email -->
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

                <!-- Mật khẩu & Xác nhận trên 1 hàng -->
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Mật khẩu</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="mat_khau" id="mat_khau_dk" required
                                   placeholder="Tối thiểu 6 ký tự"
                                   class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                            <button type="button" onclick="togglePassword('mat_khau_dk', this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-2">Xác nhận mật khẩu</label>
                        <div class="relative group">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 group-focus-within:text-blue-500 transition">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="xac_nhan_mat_khau" id="xac_nhan_mk" required
                                   placeholder="Nhập lại mật khẩu"
                                   class="w-full pl-11 pr-12 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-200 bg-gray-50 focus:bg-white">
                            <button type="button" onclick="togglePassword('xac_nhan_mk', this)"
                                    class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 transition">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Đồng ý điều khoản -->
                <div class="flex items-start gap-2">
                    <input type="checkbox" id="dieu_khoan" required
                           class="w-4 h-4 mt-0.5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    <label for="dieu_khoan" class="text-sm text-gray-500">
                        Tôi đồng ý với <a href="#" class="text-blue-600 hover:underline">Điều khoản dịch vụ</a> 
                        và <a href="#" class="text-blue-600 hover:underline">Chính sách bảo mật</a>
                    </label>
                </div>

                <button type="submit"
                        class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-3.5 rounded-xl font-semibold
                               hover:from-indigo-700 hover:to-blue-700 transition-all duration-200
                               shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50
                               transform hover:-translate-y-0.5 active:translate-y-0">
                    <i class="fas fa-user-plus mr-2"></i> Tạo tài khoản
                </button>
            </form>

            <div class="my-5 flex items-center gap-3">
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

            <p class="text-center text-sm text-gray-500 mt-5">
                Đã có tài khoản?
                <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-nhap" class="text-blue-600 hover:text-blue-700 font-semibold hover:underline">Đăng nhập</a>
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
