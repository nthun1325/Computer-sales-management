<?php
/**
 * Trang chủ
 */
// Lấy sản phẩm nổi bật & mới nhất từ API
$spNoiBatResult = ApiClient::get('/san-pham/noi-bat');
$san_pham_noi_bat = $spNoiBatResult['data'] ?? [];

$spMoiResult = ApiClient::get('/san-pham/moi-nhat');
$san_pham_moi = $spMoiResult['data'] ?? [];

// Danh mục
$dmResult = ApiClient::get('/danh-muc');
$danh_muc = $dmResult['data'] ?? [];

// Slide banner tĩnh
$slides = [
    [
        'tieu_de' => 'Laptop Gaming Siêu Khủng',
        'mo_ta' => 'Hiệu năng vượt trội, chiến mọi tựa game AAA. Giảm đến 20% cho dòng laptop gaming.',
        'mau_nen' => 'from-blue-900 via-indigo-900 to-purple-900',
        'hinh_anh' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=800&q=80',
        'duong_dan' => DUONG_DAN_TRANG . '/index.php?trang=san-pham',
        'nhan' => 'Laptop Gaming',
    ],
    [
        'tieu_de' => 'PC Văn Phòng Giá Tốt',
        'mo_ta' => 'Máy tính để bàn cấu hình ổn định, phù hợp công việc văn phòng & học tập.',
        'mau_nen' => 'from-emerald-800 via-teal-800 to-cyan-900',
        'hinh_anh' => 'https://images.unsplash.com/photo-1593062096033-9a26b09da705?w=800&q=80',
        'duong_dan' => DUONG_DAN_TRANG . '/index.php?trang=san-pham',
        'nhan' => 'PC Văn Phòng',
    ],
    [
        'tieu_de' => 'Phụ Kiện Chính Hãng',
        'mo_ta' => 'Chuột, bàn phím, tai nghe, màn hình... từ các thương hiệu hàng đầu thế giới.',
        'mau_nen' => 'from-orange-800 via-red-800 to-rose-900',
        'hinh_anh' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=800&q=80',
        'duong_dan' => DUONG_DAN_TRANG . '/index.php?trang=san-pham',
        'nhan' => 'Phụ Kiện',
    ],
    [
        'tieu_de' => 'Ưu Đãi Cuối Tuần',
        'mo_ta' => 'Flash Sale mỗi cuối tuần — giảm sốc đến 30% cho hàng trăm sản phẩm.',
        'mau_nen' => 'from-violet-900 via-purple-800 to-fuchsia-900',
        'hinh_anh' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=800&q=80',
        'duong_dan' => DUONG_DAN_TRANG . '/index.php?trang=san-pham',
        'nhan' => 'Flash Sale',
    ],
];
?>

<!-- Banner slider -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<style>

</style>
<section class="relative">
    <div class="max-w-7xl mx-auto px-4 pt-6 pb-0">
        <div class="swiper banner-swiper rounded-2xl overflow-hidden shadow-xl">
            <div class="swiper-wrapper">
                <?php foreach ($slides as $index => $slide): ?>
                <div class="swiper-slide">
                    <div class="relative w-full h-[300px] md:h-[420px] lg:h-[460px] bg-gradient-to-br <?= $slide['mau_nen'] ?> flex items-center overflow-hidden">
                        <!-- Ảnh nền -->
                        <div class="absolute inset-0">
                            <img src="<?= $slide['hinh_anh'] ?>" alt="<?= $slide['tieu_de'] ?>" class="w-full h-full object-cover opacity-30">
                        </div>
                        <!-- Overlay gradient -->
                        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/30 to-transparent"></div>

                        <div class="relative z-10 max-w-7xl mx-auto w-full px-6 md:px-12 flex items-center justify-between">
                            <div class="max-w-lg">
                                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm text-white/90 text-xs font-medium px-3 py-1.5 rounded-full mb-4">
                                    <i class="fas fa-tag"></i>
                                    <span><?= $slide['nhan'] ?></span>
                                </div>
                                <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4 leading-tight"><?= $slide['tieu_de'] ?></h2>
                                <p class="text-sm md:text-base text-white/80 mb-6 leading-relaxed"><?= $slide['mo_ta'] ?></p>
                                <div class="flex items-center gap-3">
                                    <a href="<?= $slide['duong_dan'] ?>"
                                       class="inline-flex items-center gap-2 bg-white text-gray-900 font-semibold px-6 py-3 rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-200">
                                        Xem ngay <i class="fas fa-arrow-right text-sm"></i>
                                    </a>
                                    <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham"
                                       class="inline-flex items-center gap-2 text-white/90 hover:text-white text-sm font-medium transition">
                                        Tất cả sản phẩm <i class="fas fa-chevron-right text-xs"></i>
                                    </a>
                                </div>
                            </div>
                            <!-- Ảnh sản phẩm bên phải (ẩn mobile) -->
                            <div class="hidden lg:block w-[320px] h-[320px] flex-shrink-0">
                                <img src="<?= $slide['hinh_anh'] ?>" alt="<?= $slide['tieu_de'] ?>" class="w-full h-full object-contain drop-shadow-2xl">
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            new Swiper('.banner-swiper', {
                loop: true,
                autoplay: { delay: 4500, disableOnInteraction: false },

                effect: 'fade',
                fadeEffect: { crossFade: true },
                speed: 800,
            });
        });
    </script>
</section>

<!-- Danh mục -->
<section class="max-w-7xl mx-auto px-4 py-10">
    <h2 class="text-2xl font-bold text-gray-800 mb-6" data-scroll="fade-up">Danh mục sản phẩm</h2>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4" data-scroll-children>
        <?php foreach ($danh_muc as $dm): ?>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham&danh_muc=<?= $dm['duong_dan'] ?>"
           class="bg-white rounded-xl shadow-sm border hover:shadow-md hover:border-primary/50 transition p-4 text-center group">
            <div class="w-12 h-12 bg-blue-50 text-primary rounded-lg flex items-center justify-center mx-auto mb-3 group-hover:bg-primary group-hover:text-white transition">
                <i class="fas fa-desktop text-xl"></i>
            </div>
            <span class="text-sm font-medium text-gray-700"><?= $dm['ten_danh_muc'] ?></span>
        </a>
        <?php endforeach; ?>
    </div>
</section>

<!-- Sản phẩm nổi bật -->
<?php if (!empty($san_pham_noi_bat)): ?>
<section class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6" data-scroll="fade-up">
        <h2 class="text-2xl font-bold text-gray-800">Sản phẩm nổi bật</h2>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="text-primary hover:underline text-sm">
            Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-scroll-children>
        <?php foreach ($san_pham_noi_bat as $sp): ?>
            <?php include THU_MUC_GIAO_DIEN . '/products/_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Sản phẩm mới nhất -->
<?php if (!empty($san_pham_moi)): ?>
<section class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6" data-scroll="fade-up">
        <h2 class="text-2xl font-bold text-gray-800">Sản phẩm mới nhất</h2>
        <a href="<?= DUONG_DAN_TRANG ?>/index.php?trang=san-pham" class="text-primary hover:underline text-sm">
            Xem tất cả <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4" data-scroll-children>
        <?php foreach ($san_pham_moi as $sp): ?>
            <?php include THU_MUC_GIAO_DIEN . '/products/_card.php'; ?>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<!-- Tại sao chọn chúng tôi -->
<section class="bg-white py-12 mt-6">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-8" data-scroll="fade-up">Tại sao chọn chúng tôi?</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6" data-scroll-children>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-blue-100 text-primary rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-shield-alt text-2xl"></i>
                </div>
                <h4 class="font-semibold mb-1">Hàng chính hãng</h4>
                <p class="text-sm text-gray-500">100% sản phẩm chính hãng, có tem bảo hành</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-truck text-2xl"></i>
                </div>
                <h4 class="font-semibold mb-1">Giao hàng nhanh</h4>
                <p class="text-sm text-gray-500">Giao hàng toàn quốc trong 1-3 ngày</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-undo text-2xl"></i>
                </div>
                <h4 class="font-semibold mb-1">Đổi trả dễ dàng</h4>
                <p class="text-sm text-gray-500">Đổi trả trong 7 ngày nếu lỗi</p>
            </div>
            <div class="text-center p-4">
                <div class="w-14 h-14 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-headset text-2xl"></i>
                </div>
                <h4 class="font-semibold mb-1">Hỗ trợ 24/7</h4>
                <p class="text-sm text-gray-500">Tư vấn và hỗ trợ kỹ thuật miễn phí</p>
            </div>
        </div>
    </div>
</section>
