const NguoiDung = require('../models/NguoiDung');

const NguoiDungController = {
    // GET /api/admin/nguoi-dung
    async danhSach(req, res) {
        try {
            const nguoiDung = await NguoiDung.layTatCa();
            res.json(nguoiDung);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/admin/nguoi-dung/:ma
    async chiTiet(req, res) {
        try {
            const nd = await NguoiDung.layTheoMa(req.params.ma);
            if (!nd) return res.status(404).json({ loi: 'Không tìm thấy người dùng' });
            res.json(nd);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // POST /api/admin/nguoi-dung
    async them(req, res) {
        try {
            const { ho_ten, email, mat_khau, dien_thoai, dia_chi, vai_tro } = req.body;
            if (!ho_ten || !email || !mat_khau) {
                return res.status(400).json({ loi: 'Thiếu thông tin bắt buộc' });
            }

            const daTonTai = await NguoiDung.layTheoEmail(email);
            if (daTonTai) return res.status(400).json({ loi: 'Email đã tồn tại' });

            const ma = await NguoiDung.themMoi({ ho_ten, email, mat_khau, dien_thoai, dia_chi, vai_tro });
            const nd = await NguoiDung.layTheoMa(ma);
            res.status(201).json({ thong_bao: 'Thêm người dùng thành công', nguoi_dung: nd });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/admin/nguoi-dung/:ma
    async capNhat(req, res) {
        try {
            const ma = parseInt(req.params.ma);
            const { ho_ten, email, dien_thoai, dia_chi, vai_tro, mat_khau } = req.body;

            await NguoiDung.capNhatAdmin(ma, { ho_ten, email, dien_thoai, dia_chi, vai_tro });

            if (mat_khau) {
                await NguoiDung.doiMatKhau(ma, mat_khau);
            }

            const nd = await NguoiDung.layTheoMa(ma);
            res.json({ thong_bao: 'Cập nhật thành công', nguoi_dung: nd });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // DELETE /api/admin/nguoi-dung/:ma
    async xoa(req, res) {
        try {
            const ma = parseInt(req.params.ma);
            if (ma === req.nguoiDung.ma_nguoi_dung) {
                return res.status(400).json({ loi: 'Không thể xóa chính mình' });
            }
            const affected = await NguoiDung.xoa(ma);
            if (!affected) return res.status(404).json({ loi: 'Không tìm thấy người dùng' });
            res.json({ thong_bao: 'Đã xóa người dùng' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = NguoiDungController;
