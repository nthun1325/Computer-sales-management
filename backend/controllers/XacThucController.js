const NguoiDung = require('../models/NguoiDung');
const jwt = require('jsonwebtoken');

const XacThucController = {
    // POST /api/xac-thuc/dang-ky
    async dangKy(req, res) {
        try {
            const { ho_ten, email, mat_khau, dien_thoai, dia_chi } = req.body;

            if (!ho_ten || !email || !mat_khau) {
                return res.status(400).json({ loi: 'Vui lòng điền đầy đủ thông tin' });
            }

            const daTonTai = await NguoiDung.layTheoEmail(email);
            if (daTonTai) {
                return res.status(400).json({ loi: 'Email đã được sử dụng' });
            }

            const ma = await NguoiDung.themMoi({ ho_ten, email, mat_khau, dien_thoai, dia_chi });
            const nguoiDung = await NguoiDung.layTheoMa(ma);

            const token = jwt.sign(
                { ma_nguoi_dung: nguoiDung.ma_nguoi_dung, email: nguoiDung.email, vai_tro: nguoiDung.vai_tro },
                process.env.JWT_SECRET,
                { expiresIn: '7d' }
            );

            res.status(201).json({ thong_bao: 'Đăng ký thành công', token, nguoi_dung: nguoiDung });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // POST /api/xac-thuc/dang-nhap
    async dangNhap(req, res) {
        try {
            const { email, mat_khau } = req.body;

            if (!email || !mat_khau) {
                return res.status(400).json({ loi: 'Vui lòng nhập email và mật khẩu' });
            }

            const nguoiDung = await NguoiDung.dangNhap(email, mat_khau);
            if (!nguoiDung) {
                return res.status(401).json({ loi: 'Email hoặc mật khẩu không đúng' });
            }

            const token = jwt.sign(
                { ma_nguoi_dung: nguoiDung.ma_nguoi_dung, email: nguoiDung.email, vai_tro: nguoiDung.vai_tro },
                process.env.JWT_SECRET,
                { expiresIn: '7d' }
            );

            res.json({ thong_bao: 'Đăng nhập thành công', token, nguoi_dung: nguoiDung });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // GET /api/xac-thuc/thong-tin
    async thongTin(req, res) {
        try {
            const nguoiDung = await NguoiDung.layTheoMa(req.nguoiDung.ma_nguoi_dung);
            if (!nguoiDung) return res.status(404).json({ loi: 'Không tìm thấy người dùng' });
            res.json(nguoiDung);
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/xac-thuc/cap-nhat
    async capNhat(req, res) {
        try {
            const { ho_ten, dien_thoai, dia_chi } = req.body;
            await NguoiDung.capNhat(req.nguoiDung.ma_nguoi_dung, { ho_ten, dien_thoai, dia_chi });
            const nguoiDung = await NguoiDung.layTheoMa(req.nguoiDung.ma_nguoi_dung);
            res.json({ thong_bao: 'Cập nhật thành công', nguoi_dung: nguoiDung });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    },

    // PUT /api/xac-thuc/doi-mat-khau
    async doiMatKhau(req, res) {
        try {
            const { mat_khau_moi } = req.body;
            if (!mat_khau_moi || mat_khau_moi.length < 6) {
                return res.status(400).json({ loi: 'Mật khẩu phải ít nhất 6 ký tự' });
            }
            await NguoiDung.doiMatKhau(req.nguoiDung.ma_nguoi_dung, mat_khau_moi);
            res.json({ thong_bao: 'Đổi mật khẩu thành công' });
        } catch (err) {
            res.status(500).json({ loi: err.message });
        }
    }
};

module.exports = XacThucController;
