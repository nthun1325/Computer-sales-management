const ThuongHieu = require('../models/ThuongHieu');

const ThuongHieuController = {
    // GET /api/thuong-hieu
    async danhSach(req, res) {
        try {
            const th = await ThuongHieu.layTatCa();
            res.json(th);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // POST /api/admin/thuong-hieu
    async them(req, res) {
        try {
            const ma = await ThuongHieu.themMoi(req.body);
            const th = await ThuongHieu.layTheoMa(ma);
            res.status(201).json({ thong_bao: 'Thêm thương hiệu thành công', thuong_hieu: th });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/admin/thuong-hieu/:ma
    async capNhat(req, res) {
        try {
            await ThuongHieu.capNhat(req.params.ma, req.body);
            const th = await ThuongHieu.layTheoMa(req.params.ma);
            res.json({ thong_bao: 'Cập nhật thành công', thuong_hieu: th });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // DELETE /api/admin/thuong-hieu/:ma
    async xoa(req, res) {
        try {
            const affected = await ThuongHieu.xoa(req.params.ma);
            if (!affected) return res.status(404).json({ loi: 'Không tìm thấy thương hiệu' });
            res.json({ thong_bao: 'Đã xóa thương hiệu' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = ThuongHieuController;
