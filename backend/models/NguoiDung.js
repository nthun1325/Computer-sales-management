const db = require('../config/database');
const bcrypt = require('bcryptjs');

const NguoiDung = {
    // Lấy tất cả
    async layTatCa() {
        const [rows] = await db.query(
            'SELECT ma_nguoi_dung, ho_ten, email, dien_thoai, dia_chi, anh_dai_dien, vai_tro, trang_thai, ngay_tao FROM nguoi_dung ORDER BY ma_nguoi_dung DESC'
        );
        return rows;
    },

    // Lấy theo mã
    async layTheoMa(ma) {
        const [rows] = await db.query(
            'SELECT ma_nguoi_dung, ho_ten, email, dien_thoai, dia_chi, anh_dai_dien, vai_tro, trang_thai, ngay_tao FROM nguoi_dung WHERE ma_nguoi_dung = ?', [ma]
        );
        return rows[0] || null;
    },

    // Lấy theo email (bao gồm mật khẩu cho đăng nhập)
    async layTheoEmail(email) {
        const [rows] = await db.query('SELECT * FROM nguoi_dung WHERE email = ?', [email]);
        return rows[0] || null;
    },

    // Đăng ký
    async themMoi(duLieu) {
        const matKhauMaHoa = await bcrypt.hash(duLieu.mat_khau, 10);
        const [result] = await db.query(
            'INSERT INTO nguoi_dung (ho_ten, email, dien_thoai, mat_khau, dia_chi, vai_tro) VALUES (?, ?, ?, ?, ?, ?)',
            [duLieu.ho_ten, duLieu.email, duLieu.dien_thoai || null,
                matKhauMaHoa, duLieu.dia_chi || null, duLieu.vai_tro || 'khach_hang']
        );
        return result.insertId;
    },

    // Cập nhật thông tin
    async capNhat(ma, duLieu) {
        const [result] = await db.query(
            'UPDATE nguoi_dung SET ho_ten = ?, dien_thoai = ?, dia_chi = ? WHERE ma_nguoi_dung = ?',
            [duLieu.ho_ten, duLieu.dien_thoai || null, duLieu.dia_chi || null, ma]
        );
        return result.affectedRows;
    },

    // Cập nhật (admin)
    async capNhatAdmin(ma, duLieu) {
        const [result] = await db.query(
            'UPDATE nguoi_dung SET ho_ten = ?, email = ?, dien_thoai = ?, dia_chi = ?, vai_tro = ? WHERE ma_nguoi_dung = ?',
            [duLieu.ho_ten, duLieu.email, duLieu.dien_thoai || null,
            duLieu.dia_chi || null, duLieu.vai_tro || 'khach_hang', ma]
        );
        return result.affectedRows;
    },

    // Đổi mật khẩu
    async doiMatKhau(ma, matKhau) {
        const maHoa = await bcrypt.hash(matKhau, 10);
        const [result] = await db.query(
            'UPDATE nguoi_dung SET mat_khau = ? WHERE ma_nguoi_dung = ?', [maHoa, ma]
        );
        return result.affectedRows;
    },

    // Đăng nhập
    async dangNhap(email, matKhau) {
        const nguoiDung = await this.layTheoEmail(email);
        if (nguoiDung && await bcrypt.compare(matKhau, nguoiDung.mat_khau)) {
            const { mat_khau, ...thongTin } = nguoiDung;
            return thongTin;
        }
        return null;
    },

    // Xóa
    async xoa(ma) {
        const [result] = await db.query('DELETE FROM nguoi_dung WHERE ma_nguoi_dung = ?', [ma]);
        return result.affectedRows;
    },

    // Đếm tổng
    async demTongSo() {
        const [rows] = await db.query('SELECT COUNT(*) as tong FROM nguoi_dung');
        return rows[0].tong;
    },

    // Người dùng theo tháng
    async nguoiDungTheoThang(nam = null) {
        nam = nam || new Date().getFullYear();
        const [rows] = await db.query(
            `SELECT MONTH(ngay_tao) as thang, COUNT(*) as so_luong
       FROM nguoi_dung WHERE YEAR(ngay_tao) = ?
       GROUP BY MONTH(ngay_tao) ORDER BY thang ASC`, [nam]
        );
        return rows;
    }
};

module.exports = NguoiDung;
