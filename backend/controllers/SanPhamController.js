const SanPham = require('../models/SanPham');

// Tạo đường dẫn (slug) từ tên
function taoDuongDan(str) {
    return str.toLowerCase()
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd').replace(/Đ/g, 'd')
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/[\s-]+/g, '-')
        .replace(/^-|-$/g, '');
}

const SanPhamController = {
    // GET /api/san-pham
    async danhSach(req, res) {
        try {
            const trang = parseInt(req.query.trang) || 1;
            const gioi_han = parseInt(req.query.gioi_han) || 12;
            const boLoc = {
                ma_danh_muc: req.query.ma_danh_muc,
                ma_thuong_hieu: req.query.ma_thuong_hieu,
                tim_kiem: req.query.tim_kiem,
                gia_tu: req.query.gia_tu,
                gia_den: req.query.gia_den,
                sap_xep: req.query.sap_xep
            };

            const [sanPham, tongSo] = await Promise.all([
                SanPham.layTatCa(trang, gioi_han, boLoc),
                SanPham.demTongSo(boLoc)
            ]);

            res.json({
                san_pham: sanPham,
                phan_trang: {
                    trang_hien_tai: trang,
                    tong_trang: Math.ceil(tongSo / gioi_han),
                    tong_so: tongSo,
                    gioi_han
                }
            });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/san-pham/noi-bat
    async noiBat(req, res) {
        try {
            const sp = await SanPham.layNoiBat(parseInt(req.query.gioi_han) || 8);
            res.json(sp);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/san-pham/moi-nhat
    async moiNhat(req, res) {
        try {
            const sp = await SanPham.layMoiNhat(parseInt(req.query.gioi_han) || 8);
            res.json(sp);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/san-pham/:ma
    async chiTiet(req, res) {
        try {
            const param = req.params.ma;
            // Nếu là số -> tìm theo mã, nếu là chuỗi -> tìm theo đường dẫn (slug)
            const sp = isNaN(param)
                ? await SanPham.layTheoDuongDan(param)
                : await SanPham.layTheoMa(param);
            if (!sp) return res.status(404).json({ loi: 'Không tìm thấy sản phẩm' });

            await SanPham.tangLuotXem(sp.ma_san_pham);

            const lienQuan = await SanPham.layLienQuan(sp.ma_san_pham, sp.ma_danh_muc);
            res.json({ san_pham: sp, lien_quan: lienQuan });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // POST /api/san-pham (admin)
    async them(req, res) {
        try {
            const duLieu = {
                ...req.body,
                duong_dan: taoDuongDan(req.body.ten_san_pham),
                hinh_anh: req.file ? req.file.filename : null,
                ma_sku: req.body.ma_sku || null,
                gia_khuyen_mai: req.body.gia_khuyen_mai || null
            };

            if (!duLieu.ten_san_pham || !duLieu.gia) {
                return res.status(400).json({ loi: 'Thiếu tên sản phẩm hoặc giá' });
            }

            const ma = await SanPham.themMoi(duLieu);
            const sp = await SanPham.layTheoMa(ma);
            res.status(201).json({ thong_bao: 'Thêm sản phẩm thành công', san_pham: sp });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/san-pham/:ma (admin)
    async capNhat(req, res) {
        try {
            const ma = req.params.ma;
            const spCu = await SanPham.layTheoMa(ma);
            if (!spCu) return res.status(404).json({ loi: 'Không tìm thấy sản phẩm' });

            const duLieu = {
                ...req.body,
                duong_dan: taoDuongDan(req.body.ten_san_pham || spCu.ten_san_pham),
                hinh_anh: req.file ? req.file.filename : spCu.hinh_anh,
                ma_sku: req.body.ma_sku || null,
                gia_khuyen_mai: req.body.gia_khuyen_mai || null
            };

            await SanPham.capNhat(ma, duLieu);
            const sp = await SanPham.layTheoMa(ma);
            res.json({ thong_bao: 'Cập nhật thành công', san_pham: sp });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // DELETE /api/san-pham/:ma (admin)
    async xoa(req, res) {
        try {
            const affected = await SanPham.xoa(req.params.ma);
            if (!affected) return res.status(404).json({ loi: 'Không tìm thấy sản phẩm' });
            res.json({ thong_bao: 'Đã xóa sản phẩm' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = SanPhamController;
