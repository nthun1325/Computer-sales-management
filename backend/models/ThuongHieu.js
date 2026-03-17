const db = require('../config/database');

const ThuongHieu = {
    async layTatCa() {
        const [rows] = await db.query('SELECT * FROM thuong_hieu WHERE trang_thai = 1 ORDER BY ten_thuong_hieu ASC');
        return rows;
    },

    async layTheoMa(ma) {
        const [rows] = await db.query('SELECT * FROM thuong_hieu WHERE ma_thuong_hieu = ?', [ma]);
        return rows[0] || null;
    },

    async themMoi(duLieu) {
        const [result] = await db.query(
            'INSERT INTO thuong_hieu (ten_thuong_hieu, duong_dan, logo, trang_thai) VALUES (?, ?, ?, ?)',
            [duLieu.ten_thuong_hieu, duLieu.duong_dan, duLieu.logo || null, duLieu.trang_thai ?? 1]
        );
        return result.insertId;
    },

    async capNhat(ma, duLieu) {
        const [result] = await db.query(
            'UPDATE thuong_hieu SET ten_thuong_hieu = ?, duong_dan = ?, logo = ?, trang_thai = ? WHERE ma_thuong_hieu = ?',
            [duLieu.ten_thuong_hieu, duLieu.duong_dan, duLieu.logo || null, duLieu.trang_thai ?? 1, ma]
        );
        return result.affectedRows;
    },

    async xoa(ma) {
        const [result] = await db.query('DELETE FROM thuong_hieu WHERE ma_thuong_hieu = ?', [ma]);
        return result.affectedRows;
    }
};

module.exports = ThuongHieu;
