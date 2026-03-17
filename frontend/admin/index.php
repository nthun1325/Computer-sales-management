<?php
/**
 * Điểm vào quản trị - Admin Routing (gọi API Node.js)
 */
ob_start();
session_start();

// Nạp cấu hình & helpers
require_once __DIR__ . '/../config/config.php';

// Nạp controller quản trị
require_once THU_MUC_DIEU_KHIEN . '/AdminController.php';

// Kiểm tra quyền quản trị
yeuCauQuanTri();

$trang = $_GET['trang'] ?? 'bang-dieu-khien';
$dk = new AdminController();

// Map trang → tên hiển thị breadcrumb
$ten_trang_map = [
    'bang-dieu-khien' => 'Bảng điều khiển',
    'san-pham' => 'Sản phẩm',
    'them-san-pham' => 'Thêm sản phẩm',
    'sua-san-pham' => 'Sửa sản phẩm',
    'danh-muc' => 'Danh mục',
    'don-hang' => 'Đơn hàng',
    'chi-tiet-don-hang' => 'Chi tiết đơn hàng',
    'nguoi-dung' => 'Người dùng',
    'them-nguoi-dung' => 'Thêm người dùng',
    'sua-nguoi-dung' => 'Sửa người dùng',
    'thong-ke' => 'Thống kê',
    'thong-ke-chi-tiet' => 'Thống kê chi tiết',
];
$ten_trang_hien_tai = $ten_trang_map[$trang] ?? 'Trang';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $ten_trang_hien_tai ?> - Quản trị <?= TEN_TRANG ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6366f1',
                        'primary-dark': '#4f46e5',
                        sidebar: '#0f172a',
                        'sidebar-hover': '#1e293b',
                        'sidebar-active': '#6366f1',
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; -webkit-user-select: none; -moz-user-select: none; -ms-user-select: none; user-select: none; }
        input, textarea, select { -webkit-user-select: text; -moz-user-select: text; -ms-user-select: text; user-select: text; }

        /* Sidebar transition */
        .sidebar-link { transition: all 0.2s ease; position: relative; }
        .sidebar-link:hover { background: rgba(99, 102, 241, 0.1); color: #c7d2fe; }
        .sidebar-link.active { background: linear-gradient(135deg, #6366f1, #8b5cf6); color: #fff; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4); }
        .sidebar-link.active i { color: #fff; }

        /* Card hover effects */
        .admin-card { transition: all 0.3s ease; }
        .admin-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); }

        /* Gradient stat cards */
        .stat-card { position: relative; overflow: hidden; }
        .stat-card::after { content: ''; position: absolute; top: -50%; right: -50%; width: 100%; height: 100%; background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%); pointer-events: none; }

        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.3); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.5); }
        * { scrollbar-width: thin; scrollbar-color: rgba(148,163,184,0.3) transparent; }

        /* Table row hover */
        .admin-table tbody tr { transition: background 0.15s ease; }
        .admin-table tbody tr:hover { background: #f8fafc; }

        /* Toast animation */
        @keyframes slideInRight { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
        @keyframes slideOutRight { from { transform: translateX(0); opacity: 1; } to { transform: translateX(100%); opacity: 0; } }
        .toast-enter { animation: slideInRight 0.4s ease; }
        .toast-exit { animation: slideOutRight 0.4s ease forwards; }

        /* Topbar user dropdown */
        .user-dropdown { display: none; }
        .user-trigger:hover .user-dropdown,
        .user-trigger:focus-within .user-dropdown { display: block; }
        /* Loading screen */
        .page-loader {
            position: fixed; inset: 0; z-index: 9999;
            background: #f1f5f9;
            display: flex; align-items: center; justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .page-loader.loaded { opacity: 0; visibility: hidden; pointer-events: none; }
        .loader-spinner {
            width: 40px; height: 40px;
            border: 3px solid rgba(99, 102, 241, 0.15);
            border-top-color: #6366f1;
            border-radius: 50%;
            animation: loaderSpin 0.8s linear infinite;
        }
        @keyframes loaderSpin { to { transform: rotate(360deg); } }
    </style>
</head>
<body class="bg-slate-100 min-h-screen antialiased">

<!-- Loading Screen -->
<div class="page-loader" id="pageLoader">
    <div class="text-center">
        <div class="loader-spinner mx-auto mb-4"></div>
        <p class="text-slate-400 text-xs font-medium tracking-wide">Đang tải...</p>
    </div>
</div>

<?php $thong_bao = layThongBao(); ?>
<?php if ($thong_bao): ?>
<div class="fixed top-4 right-4 z-[60] max-w-sm toast-enter" id="thongBaoFlash">
    <div class="<?= $thong_bao['loai'] === 'thanh_cong' 
        ? 'bg-gradient-to-r from-emerald-500 to-green-500' 
        : 'bg-gradient-to-r from-red-500 to-rose-500' ?> text-white pl-5 pr-3 py-3.5 rounded-xl shadow-2xl flex items-center gap-3">
        <div class="w-8 h-8 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
            <i class="fas <?= $thong_bao['loai'] === 'thanh_cong' ? 'fa-check' : 'fa-exclamation' ?> text-sm"></i>
        </div>
        <span class="text-sm font-medium flex-1"><?= $thong_bao['noi_dung'] ?></span>
        <button onclick="this.parentElement.parentElement.classList.add('toast-exit'); setTimeout(()=>this.parentElement.parentElement.remove(),400)" class="p-1 hover:bg-white/20 rounded-lg transition ml-1">
            <i class="fas fa-times text-xs"></i>
        </button>
    </div>
</div>
<script>setTimeout(() => { const el = document.getElementById('thongBaoFlash'); if(el){ el.classList.add('toast-exit'); setTimeout(()=>el.remove(),400); } }, 4000);</script>
<?php endif; ?>

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <?php include THU_MUC_GIAO_DIEN . '/layouts/sidebar.php'; ?>

    <!-- Main wrapper -->
    <div class="flex-1 flex flex-col min-h-screen">
        <!-- Top Bar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
            <div class="flex items-center justify-between h-16 px-6">
                <!-- Breadcrumb -->
                <div class="flex items-center gap-2 text-sm">
                    <a href="<?= DUONG_DAN_TRANG ?>/admin/index.php" class="text-slate-400 hover:text-primary transition">
                        <i class="fas fa-home"></i>
                    </a>
                    <i class="fas fa-chevron-right text-slate-300 text-[10px]"></i>
                    <span class="text-slate-700 font-medium"><?= $ten_trang_hien_tai ?></span>
                </div>

                <!-- Right side -->
                <div class="flex items-center gap-4">
                    <!-- Visit site -->
                    <a href="<?= DUONG_DAN_TRANG ?>/index.php" target="_blank" class="text-slate-400 hover:text-primary transition text-sm flex items-center gap-1.5" title="Xem trang chủ">
                        <i class="fas fa-external-link-alt"></i>
                        <span class="hidden md:inline">Xem trang</span>
                    </a>
                    <!-- User -->
                    <div class="user-trigger relative">
                        <button class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg hover:bg-slate-100 transition">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                <?= mb_strtoupper(mb_substr($_SESSION['ho_ten'], 0, 1)) ?>
                            </div>
                            <div class="hidden md:block text-left">
                                <p class="text-sm font-semibold text-slate-700 leading-tight"><?= $_SESSION['ho_ten'] ?></p>
                                <p class="text-[11px] text-slate-400">Quản trị viên</p>
                            </div>
                            <i class="fas fa-chevron-down text-slate-400 text-[10px] ml-1"></i>
                        </button>
                        <div class="user-dropdown absolute right-0 top-full mt-1 w-48 bg-white rounded-xl shadow-xl border border-slate-100 py-2 z-50">
                            <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=tai-khoan" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 transition">
                                <i class="fas fa-user w-4 text-center text-slate-400"></i> Tài khoản
                            </a>
                            <a href="<?= DUONG_DAN_TRANG ?>/index.php" class="flex items-center gap-2 px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 transition">
                                <i class="fas fa-store w-4 text-center text-slate-400"></i> Về cửa hàng
                            </a>
                            <hr class="my-1 border-slate-100">
                            <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=dang-xuat" class="flex items-center gap-2 px-4 py-2 text-sm text-red-500 hover:bg-red-50 transition">
                                <i class="fas fa-sign-out-alt w-4 text-center"></i> Đăng xuất
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Nội dung chính -->
        <main class="flex-1 p-6">
            <?php
            switch ($trang) {
                case 'bang-dieu-khien':
                    $dk->bangDieuKhien();
                    break;

                case 'san-pham':
                    $dk->danhSachSanPham();
                    break;

                case 'them-san-pham':
                    $dk->themSanPham();
                    break;

                case 'sua-san-pham':
                    $dk->suaSanPham();
                    break;

                case 'xoa-san-pham':
                    $dk->xoaSanPham();
                    break;

                case 'danh-muc':
                    $dk->danhSachDanhMuc();
                    break;

                case 'them-danh-muc':
                    $dk->themDanhMuc();
                    break;

                case 'xoa-danh-muc':
                    $dk->xoaDanhMuc();
                    break;

                case 'don-hang':
                    $dk->danhSachDonHang();
                    break;

                case 'chi-tiet-don-hang':
                    $dk->chiTietDonHang();
                    break;

                case 'cap-nhat-don-hang':
                    $dk->capNhatDonHang();
                    break;

                case 'nguoi-dung':
                    $dk->danhSachNguoiDung();
                    break;

                case 'them-nguoi-dung':
                    $dk->themNguoiDung();
                    break;

                case 'sua-nguoi-dung':
                    $dk->suaNguoiDung();
                    break;

                case 'xoa-nguoi-dung':
                    $dk->xoaNguoiDung();
                    break;

                case 'thong-ke':
                    $dk->thongKe();
                    break;

                case 'thong-ke-chi-tiet':
                    $dk->thongKeChiTiet();
                    break;

                default:
                    include THU_MUC_GIAO_DIEN . '/errors/404.php';
                    break;
            }
            ?>
        </main>

        <!-- Admin Footer -->
        <footer class="border-t border-slate-200 bg-white px-6 py-3">
            <div class="flex items-center justify-between text-xs text-slate-400">
                <span>&copy; <?= date('Y') ?> <?= TEN_TRANG ?>. All rights reserved.</span>
                <span>Admin Panel v2.0</span>
            </div>
        </footer>
    </div>
</div>

<script>
window.addEventListener('load', function() {
    var loader = document.getElementById('pageLoader');
    if (loader) { loader.classList.add('loaded'); setTimeout(function(){ loader.remove(); }, 600); }
});
document.addEventListener('contextmenu', function(e){ e.preventDefault(); });
document.addEventListener('keydown', function(e){
    if(e.key==='F12') e.preventDefault();
    if(e.ctrlKey && e.shiftKey && (e.key==='I'||e.key==='J'||e.key==='C')) e.preventDefault();
    if(e.ctrlKey && e.key==='u') e.preventDefault();
});
</script>
</body>
</html>
