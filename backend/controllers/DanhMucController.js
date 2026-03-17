const DanhMuc = require('../models/DanhMuc');

const DanhMucController = {
    // GET /api/danh-muc
    async danhSach(req, res) {
        try {
            const danhMuc = await DanhMuc.layTatCa();
            res.json(danhMuc);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/danh-muc (có đếm sản phẩm)
    async danhSachAdmin(req, res) {
        try {
            const danhMuc = await DanhMuc.layTatCaAdmin();
            res.json(danhMuc);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/danh-muc/:ma
    async chiTiet(req, res) {
        try {
            const dm = await DanhMuc.layTheoMa(req.params.ma);
            if (!dm) return res.status(404).json({ loi: 'Không tìm thấy danh mục' });
            res.json(dm);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // POST /api/admin/danh-muc
    async them(req, res) {
        try {
            const ma = await DanhMuc.themMoi(req.body);
            const dm = await DanhMuc.layTheoMa(ma);
            res.status(201).json({ thong_bao: 'Thêm danh mục thành công', danh_muc: dm });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/admin/danh-muc/:ma
    async capNhat(req, res) {
        try {
            await DanhMuc.capNhat(req.params.ma, req.body);
            const dm = await DanhMuc.layTheoMa(req.params.ma);
            res.json({ thong_bao: 'Cập nhật thành công', danh_muc: dm });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // DELETE /api/admin/danh-muc/:ma
    async xoa(req, res) {
        try {
            const affected = await DanhMuc.xoa(req.params.ma);
            if (!affected) return res.status(404).json({ loi: 'Không tìm thấy danh mục' });
            res.json({ thong_bao: 'Đã xóa danh mục' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = DanhMucController;
