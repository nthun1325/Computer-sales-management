const db = require('../config/database');

const DanhMuc = {
    async layTatCa() {
        const [rows] = await db.query('SELECT * FROM danh_muc WHERE trang_thai = 1 ORDER BY ten_danh_muc ASC');
        return rows;
    },

    async layTatCaAdmin() {
        const [rows] = await db.query(
            `SELECT dm.*, (SELECT COUNT(*) FROM san_pham WHERE ma_danh_muc = dm.ma_danh_muc) as so_san_pham
       FROM danh_muc dm ORDER BY dm.ma_danh_muc DESC`
        );
        return rows;
    },

    async layTheoMa(ma) {
        const [rows] = await db.query('SELECT * FROM danh_muc WHERE ma_danh_muc = ?', [ma]);
        return rows[0] || null;
    },

    async layTheoDuongDan(duongDan) {
        const [rows] = await db.query('SELECT * FROM danh_muc WHERE duong_dan = ?', [duongDan]);
        return rows[0] || null;
    },

    async themMoi(duLieu) {
        const [result] = await db.query(
            'INSERT INTO danh_muc (ten_danh_muc, duong_dan, mo_ta, hinh_anh, ma_danh_muc_cha, trang_thai) VALUES (?, ?, ?, ?, ?, ?)',
            [duLieu.ten_danh_muc, duLieu.duong_dan, duLieu.mo_ta || '', duLieu.hinh_anh || null,
            duLieu.ma_danh_muc_cha || null, duLieu.trang_thai ?? 1]
        );
        return result.insertId;
    },

    async capNhat(ma, duLieu) {
        const [result] = await db.query(
            'UPDATE danh_muc SET ten_danh_muc = ?, duong_dan = ?, mo_ta = ?, hinh_anh = ?, ma_danh_muc_cha = ?, trang_thai = ? WHERE ma_danh_muc = ?',
            [duLieu.ten_danh_muc, duLieu.duong_dan, duLieu.mo_ta || '', duLieu.hinh_anh || null,
            duLieu.ma_danh_muc_cha || null, duLieu.trang_thai ?? 1, ma]
        );
        return result.affectedRows;
    },

    async xoa(ma) {
        const [result] = await db.query('DELETE FROM danh_muc WHERE ma_danh_muc = ?', [ma]);
        return result.affectedRows;
    }
};

module.exports = DanhMuc;
