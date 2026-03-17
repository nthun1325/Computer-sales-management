<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $tieu_de ?? TEN_TRANG ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#2563eb',
                        secondary: '#64748b',
                    }
                }
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var dropdowns = document.querySelectorAll('.dropdown');
            dropdowns.forEach(function(drop) {
                var trigger = drop.querySelector('a');
                if (trigger) {
                    trigger.addEventListener('click', function(e) {
                        e.preventDefault();
                        drop.classList.toggle('open');
                    });
                }
                document.addEventListener('click', function(e) {
                    if (!drop.contains(e.target)) {
                        drop.classList.remove('open');
                    }
                });
            });
        });
    </script>
    <style>
        /* Chống copy & bôi đen */
        body { -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
        input, textarea, select { -webkit-user-select: text; -moz-user-select: text; -ms-user-select: text; user-select: text; }

        [x-cloak] {
            display: none !important;
        }

        .dropdown:hover .dropdown-menu,
        .dropdown:focus-within .dropdown-menu,
        .dropdown.open .dropdown-menu {
            display: block;
        }
    

        /* Custom scrollbar - mỏng, hiện khi hover */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.4);
            border-radius: 9999px;
            transition: background 0.2s;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(100, 116, 139, 0.7);
        }

        ::-webkit-scrollbar-corner {
            background: transparent;
        }

        /* Firefox */
        * {
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.4) transparent;
        }

        /* Smooth transitions */
        a,
        button {
            transition: all 0.2s ease;
        }

        /* Card hover lift */
        .hover-lift {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.35);
        }

        /* Gradient text */
        .text-gradient {
            background: linear-gradient(135deg, #2563eb, #7c3aed);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Focus ring */
        input:focus,
        select:focus,
        textarea:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.3);
        }

        /* Animate fade in */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.4s ease-out;
        }

        /* Flash thông báo đẹp hơn */
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(60px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .flash-animate {
            animation: slideInRight 0.35s ease-out;
        }

        /* Dropdown mượt */
        .dropdown .dropdown-menu {
            opacity: 0;
            transform: translateY(8px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .dropdown:hover .dropdown-menu {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
            display: block;
        }

        /* Image zoom nhẹ */
        .img-zoom {
            overflow: hidden;
        }

        .img-zoom img {
            transition: transform 0.4s ease;
        }

        .img-zoom:hover img {
            transform: scale(1.06);
        }

        /* Pulse nhẹ cho badge */
        @keyframes badgePulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.15);
            }
        }

        .badge-pulse {
            animation: badgePulse 2s ease-in-out infinite;
        }

        /* ============ DARK THEME (Tailwind Slate) ============ */
        *, ::before, ::after { border-color: #334155; }

        /* Surfaces — dùng bảng màu slate chính thức của Tailwind */
        .bg-white { background-color: #1e293b !important; }            /* slate-800 */
        .bg-gray-50 { background-color: #1e293b !important; }           /* slate-800 */
        .bg-gray-100 { background-color: #334155 !important; }          /* slate-700 */
        .bg-gray-200 { background-color: #475569 !important; }          /* slate-600 */

        /* Tinted surfaces — tone nhẹ trên nền tối */
        .bg-blue-50 { background-color: rgba(59,130,246,0.1) !important; }
        .bg-blue-100 { background-color: rgba(59,130,246,0.15) !important; }
        .bg-green-50 { background-color: rgba(34,197,94,0.1) !important; }
        .bg-green-100 { background-color: rgba(34,197,94,0.15) !important; }
        .bg-yellow-50 { background-color: rgba(234,179,8,0.1) !important; }
        .bg-yellow-100 { background-color: rgba(234,179,8,0.15) !important; }
        .bg-purple-50 { background-color: rgba(168,85,247,0.1) !important; }
        .bg-purple-100 { background-color: rgba(168,85,247,0.15) !important; }
        .bg-red-50 { background-color: rgba(239,68,68,0.1) !important; }
        .bg-red-100 { background-color: rgba(239,68,68,0.15) !important; }
        .bg-orange-50 { background-color: rgba(249,115,22,0.1) !important; }
        .bg-indigo-50 { background-color: rgba(99,102,241,0.1) !important; }
        .bg-pink-50 { background-color: rgba(236,72,153,0.1) !important; }
        .bg-emerald-50 { background-color: rgba(16,185,129,0.1) !important; }

        /* Text — Tailwind slate palette */
        .text-gray-900 { color: #f8fafc !important; }           /* slate-50 */
        .text-gray-800 { color: #e2e8f0 !important; }           /* slate-200 */
        .text-gray-700 { color: #cbd5e1 !important; }           /* slate-300 */
        .text-gray-600 { color: #94a3b8 !important; }           /* slate-400 */
        .text-gray-500 { color: #64748b !important; }           /* slate-500 */
        .text-gray-400 { color: #94a3b8 !important; }           /* slate-400 */

        /* Border overrides */
        .border, .border-gray-200, .border-gray-300,
        .border-blue-200, .border-b, .border-t { border-color: #334155 !important; }  /* slate-700 */
        .divide-y > :not([hidden]) ~ :not([hidden]) { border-color: #334155 !important; }

        /* Hover states */
        .hover\:bg-gray-50:hover { background-color: #334155 !important; }
        .hover\:bg-gray-100:hover { background-color: #475569 !important; }
        .hover\:bg-gray-200:hover { background-color: #64748b !important; }
        .hover\:border-primary:hover { border-color: #2563eb !important; }

        /* Inputs & form elements */
        input:not([type="radio"]):not([type="checkbox"]):not([type="submit"]):not([type="button"]),
        select, textarea {
            background-color: #0f172a !important;               /* slate-900 */
            color: #e2e8f0 !important;
            border-color: #334155 !important;
        }
        input::placeholder, textarea::placeholder { color: #64748b !important; }
        input:disabled, textarea:disabled { background-color: #0f172a !important; color: #64748b !important; }
        .focus\:bg-white:focus { background-color: #1e293b !important; }

        /* Primary with opacity */
        .bg-primary\/10 { background-color: rgba(37, 99, 235, 0.15) !important; }
        .bg-primary\/5 { background-color: rgba(37, 99, 235, 0.08) !important; }

        /* Banner slider CTA */
        .banner-swiper .bg-white {
            background-color: rgba(255,255,255,0.12) !important;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2) !important;
        }
        .banner-swiper .text-gray-900 { color: #fff !important; }

        /* Section đặc biệt */
        .bg-white.py-12 { background-color: #0f172a !important; } /* "Tại sao chọn chúng tôi" */

        /* Line-through price */
        .line-through { color: #64748b !important; }

        /* Scrollbar */
        ::-webkit-scrollbar-thumb { background: rgba(100, 116, 139, 0.4); }
        ::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.7); }
        * { scrollbar-color: rgba(100,116,139,0.4) transparent; }

        /* ============ SCROLL ANIMATIONS ============ */
        [data-scroll] {
            opacity: 0;
            transition: opacity 0.7s ease, transform 0.7s cubic-bezier(.22,.68,0,1.04);
            will-change: opacity, transform;
        }
        [data-scroll].visible { opacity: 1; transform: translate(0,0) scale(1) !important; }

        [data-scroll="fade-up"]   { transform: translateY(50px); }
        [data-scroll="fade-down"] { transform: translateY(-50px); }
        [data-scroll="fade-left"] { transform: translateX(50px); }
        [data-scroll="fade-right"]{ transform: translateX(-50px); }
        [data-scroll="zoom-in"]   { transform: scale(0.85); }
        [data-scroll="flip-up"]   { transform: perspective(600px) rotateX(15deg) translateY(40px); }

        /* Stagger delay cho các phần tử con */
        [data-scroll-children] > *:nth-child(1)  { transition-delay: 0s; }
        [data-scroll-children] > *:nth-child(2)  { transition-delay: 0.08s; }
        [data-scroll-children] > *:nth-child(3)  { transition-delay: 0.16s; }
        [data-scroll-children] > *:nth-child(4)  { transition-delay: 0.24s; }
        [data-scroll-children] > *:nth-child(5)  { transition-delay: 0.32s; }
        [data-scroll-children] > *:nth-child(6)  { transition-delay: 0.40s; }
        [data-scroll-children] > *:nth-child(7)  { transition-delay: 0.48s; }
        [data-scroll-children] > *:nth-child(8)  { transition-delay: 0.56s; }

        [data-scroll-children] > * {
            opacity: 0; transform: translateY(30px);
            transition: opacity 0.5s ease, transform 0.5s cubic-bezier(.22,.68,0,1.04);
        }
        [data-scroll-children].visible > * {
            opacity: 1; transform: translateY(0);
        }
        /* Loading screen */
        .page-loader {
            position: fixed; inset: 0; z-index: 9999;
            background: #0f172a;
            display: flex; align-items: center; justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .page-loader.loaded { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-spinner {
            width: 44px; height: 44px;
            border: 3px solid rgba(37, 99, 235, 0.15);
            border-top-color: #2563eb;
            border-radius: 50%;
            animation: loaderSpin 0.8s linear infinite;
        }
        @keyframes loaderSpin { to { transform: rotate(360deg); } }
    </style>
</head>

<body class="bg-[#0f172a] text-slate-300 min-h-screen flex flex-col">

<!-- Loading Screen -->
<div class="page-loader" id="pageLoader">
    <div class="text-center">
        <div class="loader-spinner mx-auto mb-4"></div>
        <p class="text-slate-500 text-sm font-medium tracking-wide">Đang tải...</p>
    </div>
</div>

    <?php $thong_bao = layThongBao(); ?>
    <?php if ($thong_bao): ?>
        <div class="fixed top-4 right-4 z-50 max-w-sm flash-animate" id="thongBaoFlash">
            <div class="<?= $thong_bao['loai'] === 'thanh_cong' ? 'bg-gradient-to-r from-green-500 to-emerald-600' : 'bg-gradient-to-r from-red-500 to-rose-600' ?> text-white px-6 py-3 rounded-xl shadow-2xl flex items-center gap-3 backdrop-blur-sm">
                <i class="fas <?= $thong_bao['loai'] === 'thanh_cong' ? 'fa-check-circle' : 'fa-exclamation-circle' ?>"></i>
                <span><?= $thong_bao['noi_dung'] ?></span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-white/80 hover:text-white">&times;</button>
            </div>
        </div>
        <script>
            setTimeout(() => {
                document.getElementById('thongBaoFlash')?.remove();
            }, 4000);
        </script>
    <?php endif; ?>

    <?php
    $danhMucMenu = layDanhMucMenu();
    $soLuongGio = soLuongGioHang();
    ?>

    <header class="sticky top-0 z-40 shadow-md">

        <!-- === Thanh trên cùng === -->
        <div class="bg-gray-900 text-gray-300 text-xs">
            <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-8">
                <div class="flex items-center gap-4">
                    <span><i class="fas fa-phone-alt mr-1"></i> 0395 708 990</span>
                    <span class="hidden sm:inline"><i class="fas fa-envelope mr-1"></i> nthun130225@gmail.com</span>
                </div>
                <div class="flex items-center gap-4">
                    <?php if (daDangNhap()): ?>
                        <span>Xin chào, <strong class="text-white"><?= $_SESSION['ho_ten'] ?></strong></span>
                        <?php if (laQuanTri()): ?>
                            <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php" class="hover:text-white transition"><i class="fas fa-cog mr-1"></i>Quản trị</a>
                        <?php endif; ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-xuat" class="hover:text-white transition"><i class="fas fa-sign-out-alt mr-1"></i>Đăng xuất</a>
                    <?php else: ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-nhap" class="hover:text-white transition"><i class="fas fa-sign-in-alt mr-1"></i>Đăng nhập</a>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-ky" class="hover:text-white transition"><i class="fas fa-user-plus mr-1"></i>Đăng ký</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- === Thanh chính: Logo - Tìm kiếm - Tiện ích === -->
        <div class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16 gap-4">
                <!-- Logo -->
                <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="flex items-center gap-2.5 flex-shrink-0 group">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:shadow-blue-500/50 transition-all duration-300 group-hover:scale-105">
                        <i class="fas fa-microchip text-white text-lg"></i>
                    </div>
                    <div class="hidden sm:block">
                        <span class="text-lg font-extrabold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent leading-tight block"><?= TEN_TRANG ?></span>
                        <span class="text-[10px] text-slate-400 font-medium tracking-wider uppercase">Technology Store</span>
                    </div>
                </a>

                <!-- Tìm kiếm -->
                <form action="<?= DUONG_DAN_TRANG ?>/index.php" method="GET" class="flex-1 max-w-xl">
                    <input type="hidden" name="trang" value="tim-kiem">
                    <div class="flex">
                        <input type="text" name="tu_khoa" placeholder="Tìm kiếm sản phẩm, thương hiệu..."
                            class="w-full px-4 py-2 border border-gray-300 rounded-l-lg text-sm focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary">
                        <button type="submit" class="px-5 py-2 bg-primary text-white rounded-r-lg hover:bg-blue-700 transition">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>

                <!-- Tiện ích phải -->
                <div class="flex items-center gap-5 flex-shrink-0">
                    <!-- Hotline -->
                    <div class="hidden lg:flex items-center gap-2 text-sm">
                        <div class="w-9 h-9 bg-blue-50 text-primary rounded-full flex items-center justify-center">
                            <i class="fas fa-headset"></i>
                        </div>
                        <div class="leading-tight">
                            <p class="text-xs text-gray-400">Hotline</p>
                            <p class="font-semibold text-gray-800">0395 708 990</p>
                        </div>
                    </div>

                    <!-- Tài khoản -->
                    <?php if (daDangNhap()): ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tai-khoan" class="flex items-center gap-2 text-sm text-gray-600 hover:text-primary transition">
                                <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="hidden md:block leading-tight">
                                    <p class="text-xs text-gray-400">Tài khoản</p>
                                    <p class="font-medium text-gray-700"><?= $_SESSION['ho_ten'] ?></p>
                                </div>
                        </a>
                    <?php else: ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-nhap" class="flex items-center gap-2 text-sm text-gray-600 hover:text-primary transition">
                            <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center">
                                <i class="fas fa-sign-in-alt"></i>
                            </div>
                            <div class="hidden md:block leading-tight">
                                <p class="text-xs text-gray-400">Đăng nhập</p>
                                <p class="font-medium text-gray-700">Tài khoản</p>
                            </div>
                        </a>
                    <?php endif; ?>
                    <!-- Giỏ hàng -->
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=gio-hang" class="flex items-center gap-2 text-sm text-gray-600 hover:text-primary transition relative">
                        <div class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center relative">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($soLuongGio > 0): ?>
                                <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] font-bold rounded-full w-4 h-4 flex items-center justify-center badge-pulse"><?= $soLuongGio ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="hidden md:block leading-tight">
                            <p class="text-xs text-gray-400">Giỏ hàng</p>
                            <p class="font-medium text-gray-700">(<?= $soLuongGio ?>) sản phẩm</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- === Thanh menu danh mục === -->
        <nav class="bg-primary text-white">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex items-center h-11">
                    <!-- Nút menu mobile -->
                    <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden mr-3 text-white">
                        <i class="fas fa-bars text-lg"></i>
                    </button>

                    <!-- Trang chủ -->
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="flex items-center gap-1 px-4 h-full text-sm font-medium hover:bg-blue-700 transition">
                        <i class="fas fa-home"></i>
                        <span class="hidden sm:inline">Trang chủ</span>
                    </a>

                    <!-- Danh mục -->
                    <?php foreach ($danhMucMenu as $dm): ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham&danh_muc=<?= $dm['duong_dan'] ?>"
                            class="hidden md:flex items-center px-4 h-full text-sm font-medium hover:bg-blue-700 transition">
                            <?= $dm['ten_danh_muc'] ?>
                        </a>
                    <?php endforeach; ?>

                    <!-- Tất cả SP -->
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
                        class="hidden md:flex items-center px-4 h-full text-sm font-medium hover:bg-blue-700 transition ml-auto">
                        <i class="fas fa-th-large mr-1"></i> Tất cả sản phẩm
                    </a>
                </div>

                <!-- Mobile menu -->
                <div id="mobileMenu" class="hidden md:hidden pb-3 space-y-1">
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="block px-3 py-2 rounded text-sm hover:bg-blue-700 transition">Tất cả sản phẩm</a>
                    <?php foreach ($danhMucMenu as $dm): ?>
                        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham&danh_muc=<?= $dm['duong_dan'] ?>"
                            class="block px-3 py-2 rounded text-sm hover:bg-blue-700 transition">
                            <?= $dm['ten_danh_muc'] ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>

    </header>

    <!-- Nội dung chính -->
    <main class="flex-1">