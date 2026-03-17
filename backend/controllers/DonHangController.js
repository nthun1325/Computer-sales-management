const DonHang = require('../models/DonHang');

const DonHangController = {
    // POST /api/don-hang (đặt hàng, cần đăng nhập)
    async datHang(req, res) {
        try {
            const { ho_ten, dien_thoai, dia_chi, email, ghi_chu, phuong_thuc_thanh_toan, san_pham } = req.body;

            if (!ho_ten || !dien_thoai || !dia_chi || !san_pham || !san_pham.length) {
                return res.status(400).json({ loi: 'Thiếu thông tin đặt hàng' });
            }

            let tamTinh = 0;
            for (const sp of san_pham) {
                tamTinh += sp.gia * sp.so_luong;
            }

            const duLieu = {
                ma_nguoi_dung: req.nguoiDung.ma_nguoi_dung,
                ho_ten, email, dien_thoai, dia_chi, ghi_chu,
                tam_tinh: tamTinh,
                tong_tien: tamTinh,
                phuong_thuc_thanh_toan
            };

            const maDonHang = await DonHang.taoMoi(duLieu, san_pham);
            const donHang = await DonHang.layTheoMa(maDonHang);
            const chiTiet = await DonHang.layChiTiet(maDonHang);

            res.status(201).json({
                thong_bao: 'Đặt hàng thành công',
                don_hang: donHang,
                chi_tiet: chiTiet
            });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/don-hang (đơn hàng của tôi)
    async donHangCuaToi(req, res) {
        try {
            const donHang = await DonHang.layTheoNguoiDung(req.nguoiDung.ma_nguoi_dung);
            res.json(donHang);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/don-hang/:ma
    async chiTiet(req, res) {
        try {
            const donHang = await DonHang.layTheoMa(req.params.ma);
            if (!donHang) return res.status(404).json({ loi: 'Không tìm thấy đơn hàng' });

            // Chỉ cho xem đơn của mình hoặc admin
            if (donHang.ma_nguoi_dung !== req.nguoiDung.ma_nguoi_dung && req.nguoiDung.vai_tro !== 'quan_tri') {
                return res.status(403).json({ loi: 'Không có quyền' });
            }

            const chiTiet = await DonHang.layChiTiet(req.params.ma);
            res.json({ don_hang: donHang, chi_tiet: chiTiet });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // --- ADMIN ---

    // GET /api/admin/don-hang
    async tatCa(req, res) {
        try {
            const trang = parseInt(req.query.trang) || 1;
            const donHang = await DonHang.layTatCa(trang);
            const tongSo = await DonHang.demTongSo();
            res.json({ don_hang: donHang, tong_so: tongSo });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/admin/don-hang/:ma/trang-thai
    async capNhatTrangThai(req, res) {
        try {
            const { trang_thai } = req.body;
            const trangThaiHopLe = ['cho_xu_ly', 'da_xac_nhan', 'dang_giao', 'da_giao', 'da_huy'];
            if (!trangThaiHopLe.includes(trang_thai)) {
                return res.status(400).json({ loi: 'Trạng thái không hợp lệ' });
            }

            await DonHang.capNhatTrangThai(req.params.ma, trang_thai);
            res.json({ thong_bao: 'Cập nhật trạng thái thành công' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = DonHangController;
