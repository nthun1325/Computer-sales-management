const DonHang = require('../models/DonHang');
const SanPham = require('../models/SanPham');
const NguoiDung = require('../models/NguoiDung');

const ThongKeController = {
    // GET /api/admin/thong-ke/tong-quan
    async tongQuan(req, res) {
        try {
            const [doanhThu, tongDon, tongSP, tongND, homNay, trungBinh] = await Promise.all([
                DonHang.thongKeDoanhThu(),
                DonHang.demTongSo(),
                SanPham.demTongSo(),
                NguoiDung.demTongSo(),
                DonHang.donHangHomNay(),
                DonHang.giaTriTrungBinh()
            ]);

            res.json({
                doanh_thu: doanhThu.doanh_thu || 0,
                tong_don: tongDon,
                tong_san_pham: tongSP,
                tong_nguoi_dung: tongND,
                doanh_thu_hom_nay: homNay.doanh_thu || 0,
                don_hom_nay: homNay.so_don || 0,
                gia_tri_trung_binh: trungBinh
            });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/doanh-thu?nam=2026
    async doanhThuTheoThang(req, res) {
        try {
            const nam = req.query.nam || new Date().getFullYear();
            const data = await DonHang.doanhThuTheoThang(nam);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/doanh-thu-ngay?tu_ngay=...&den_ngay=...
    async doanhThuTheoNgay(req, res) {
        try {
            const { tu_ngay, den_ngay } = req.query;
            if (!tu_ngay || !den_ngay) {
                return res.status(400).json({ loi: 'Cần tu_ngay và den_ngay' });
            }
            const data = await DonHang.doanhThuTheoNgay(tu_ngay, den_ngay);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/trang-thai
    async trangThaiDon(req, res) {
        try {
            const data = await DonHang.demTheoTrangThai();
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/san-pham-ban-chay?tu_ngay=...&den_ngay=...
    async sanPhamBanChay(req, res) {
        try {
            const { tu_ngay, den_ngay } = req.query;
            const data = await SanPham.thongKeBanChay(tu_ngay, den_ngay);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/top-khach-hang
    async topKhachHang(req, res) {
        try {
            const gioiHan = parseInt(req.query.gioi_han) || 10;
            const data = await DonHang.topKhachHang(gioiHan);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/don-hang-gan-day
    async donHangGanDay(req, res) {
        try {
            const gioiHan = parseInt(req.query.gioi_han) || 10;
            const data = await DonHang.donHangGanDay(gioiHan);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/thong-ke/nguoi-dung?nam=2026
    async nguoiDungTheoThang(req, res) {
        try {
            const nam = req.query.nam || new Date().getFullYear();
            const data = await NguoiDung.nguoiDungTheoThang(nam);
            res.json(data);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = ThongKeController;
