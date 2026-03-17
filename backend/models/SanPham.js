const db = require('../config/database');

const SanPham = {
    // Lấy tất cả (có phân trang, lọc)
    async layTatCa(trang = 1, gioiHan = 12, boLoc = {}) {
        let dieuKien = 'WHERE sp.trang_thai = 1';
        const thamSo = [];

        if (boLoc.ma_danh_muc) {
            dieuKien += ' AND sp.ma_danh_muc = ?';
            thamSo.push(boLoc.ma_danh_muc);
        }
        if (boLoc.ma_thuong_hieu) {
            dieuKien += ' AND sp.ma_thuong_hieu = ?';
            thamSo.push(boLoc.ma_thuong_hieu);
        }
        if (boLoc.tim_kiem) {
            dieuKien += ' AND (sp.ten_san_pham LIKE ? OR sp.mo_ta LIKE ?)';
            thamSo.push(`%${boLoc.tim_kiem}%`, `%${boLoc.tim_kiem}%`);
        }
        if (boLoc.gia_tu) {
            dieuKien += ' AND sp.gia >= ?';
            thamSo.push(boLoc.gia_tu);
        }
        if (boLoc.gia_den) {
            dieuKien += ' AND sp.gia <= ?';
            thamSo.push(boLoc.gia_den);
        }

        let sapXep = 'ORDER BY sp.ngay_tao DESC';
        switch (boLoc.sap_xep) {
            case 'gia_tang': sapXep = 'ORDER BY sp.gia ASC'; break;
            case 'gia_giam': sapXep = 'ORDER BY sp.gia DESC'; break;
            case 'ten_az': sapXep = 'ORDER BY sp.ten_san_pham ASC'; break;
            case 'moi_nhat': sapXep = 'ORDER BY sp.ngay_tao DESC'; break;
            case 'pho_bien': sapXep = 'ORDER BY sp.luot_xem DESC'; break;
        }

        const batDau = (trang - 1) * gioiHan;
        const sql = `SELECT sp.*, dm.ten_danh_muc, th.ten_thuong_hieu
      FROM san_pham sp
      LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc
      LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
      ${dieuKien} ${sapXep}
      LIMIT ? OFFSET ?`;
        thamSo.push(gioiHan, batDau);

        const [rows] = await db.query(sql, thamSo);
        return rows;
    },

    // Đếm tổng sản phẩm
    async demTongSo(boLoc = {}) {
        let dieuKien = 'WHERE trang_thai = 1';
        const thamSo = [];
        if (boLoc.ma_danh_muc) { dieuKien += ' AND ma_danh_muc = ?'; thamSo.push(boLoc.ma_danh_muc); }
        if (boLoc.tim_kiem) {
            dieuKien += ' AND (ten_san_pham LIKE ? OR mo_ta LIKE ?)';
            thamSo.push(`%${boLoc.tim_kiem}%`, `%${boLoc.tim_kiem}%`);
        }
        const [rows] = await db.query(`SELECT COUNT(*) as tong FROM san_pham ${dieuKien}`, thamSo);
        return rows[0].tong;
    },

    // Lấy theo mã
    async layTheoMa(ma) {
        const [rows] = await db.query(
            `SELECT sp.*, dm.ten_danh_muc, th.ten_thuong_hieu
       FROM san_pham sp
       LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc
       LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
       WHERE sp.ma_san_pham = ?`, [ma]
        );
        return rows[0] || null;
    },

    // Lấy theo đường dẫn
    async layTheoDuongDan(duongDan) {
        const [rows] = await db.query(
            `SELECT sp.*, dm.ten_danh_muc, th.ten_thuong_hieu
       FROM san_pham sp
       LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc
       LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
       WHERE sp.duong_dan = ?`, [duongDan]
        );
        return rows[0] || null;
    },

    // Sản phẩm nổi bật
    async layNoiBat(gioiHan = 8) {
        const [rows] = await db.query(
            `SELECT sp.*, dm.ten_danh_muc, th.ten_thuong_hieu
       FROM san_pham sp
       LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc
       LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
       WHERE sp.noi_bat = 1 AND sp.trang_thai = 1
       ORDER BY sp.ngay_tao DESC LIMIT ?`, [gioiHan]
        );
        return rows;
    },

    // Sản phẩm mới nhất
    async layMoiNhat(gioiHan = 8) {
        const [rows] = await db.query(
            `SELECT sp.*, dm.ten_danh_muc, th.ten_thuong_hieu
       FROM san_pham sp
       LEFT JOIN danh_muc dm ON sp.ma_danh_muc = dm.ma_danh_muc
       LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
       WHERE sp.trang_thai = 1
       ORDER BY sp.ngay_tao DESC LIMIT ?`, [gioiHan]
        );
        return rows;
    },

    // Sản phẩm liên quan
    async layLienQuan(maSanPham, maDanhMuc, gioiHan = 4) {
        const [rows] = await db.query(
            `SELECT sp.*, th.ten_thuong_hieu
       FROM san_pham sp
       LEFT JOIN thuong_hieu th ON sp.ma_thuong_hieu = th.ma_thuong_hieu
       WHERE sp.ma_danh_muc = ? AND sp.ma_san_pham != ? AND sp.trang_thai = 1
       ORDER BY RAND() LIMIT ?`, [maDanhMuc, maSanPham, gioiHan]
        );
        return rows;
    },

    // Thêm sản phẩm
    async themMoi(duLieu) {
        const sql = `INSERT INTO san_pham (ma_danh_muc, ma_thuong_hieu, ten_san_pham, duong_dan, ma_sku, mo_ta, thong_so_ky_thuat, gia, gia_khuyen_mai, so_luong, hinh_anh, danh_sach_anh, noi_bat, trang_thai)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`;
        const [result] = await db.query(sql, [
            duLieu.ma_danh_muc, duLieu.ma_thuong_hieu || null,
            duLieu.ten_san_pham, duLieu.duong_dan, duLieu.ma_sku || null,
            duLieu.mo_ta || '', duLieu.thong_so_ky_thuat || null,
            duLieu.gia, duLieu.gia_khuyen_mai || null,
            duLieu.so_luong || 0, duLieu.hinh_anh || null,
            duLieu.danh_sach_anh || null, duLieu.noi_bat || 0,
            duLieu.trang_thai ?? 1
        ]);
        return result.insertId;
    },

    // Cập nhật sản phẩm
    async capNhat(ma, duLieu) {
        const sql = `UPDATE san_pham SET
      ma_danh_muc = ?, ma_thuong_hieu = ?, ten_san_pham = ?, duong_dan = ?, ma_sku = ?,
      mo_ta = ?, thong_so_ky_thuat = ?, gia = ?, gia_khuyen_mai = ?,
      so_luong = ?, hinh_anh = ?, noi_bat = ?, trang_thai = ?
      WHERE ma_san_pham = ?`;
        const [result] = await db.query(sql, [
            duLieu.ma_danh_muc, duLieu.ma_thuong_hieu || null,
            duLieu.ten_san_pham, duLieu.duong_dan, duLieu.ma_sku || null,
            duLieu.mo_ta || '', duLieu.thong_so_ky_thuat || null,
            duLieu.gia, duLieu.gia_khuyen_mai || null,
            duLieu.so_luong || 0, duLieu.hinh_anh || null,
            duLieu.noi_bat || 0, duLieu.trang_thai ?? 1, ma
        ]);
        return result.affectedRows;
    },

    // Xóa
    async xoa(ma) {
        const [result] = await db.query('DELETE FROM san_pham WHERE ma_san_pham = ?', [ma]);
        return result.affectedRows;
    },

    // Tăng lượt xem
    async tangLuotXem(ma) {
        await db.query('UPDATE san_pham SET luot_xem = luot_xem + 1 WHERE ma_san_pham = ?', [ma]);
    },

    // Thống kê bán chạy
    async thongKeBanChay(ngayBatDau = null, ngayKetThuc = null) {
        let dieuKien = "WHERE dh.trang_thai != 'da_huy'";
        const thamSo = [];
        if (ngayBatDau) { dieuKien += ' AND dh.ngay_tao >= ?'; thamSo.push(ngayBatDau); }
        if (ngayKetThuc) { dieuKien += ' AND dh.ngay_tao <= ?'; thamSo.push(ngayKetThuc); }
        const [rows] = await db.query(
            `SELECT sp.ten_san_pham, sp.hinh_anh, SUM(ct.so_luong) AS so_luong_ban
       FROM chi_tiet_don_hang ct
       JOIN don_hang dh ON ct.ma_don_hang = dh.ma_don_hang
       JOIN san_pham sp ON ct.ma_san_pham = sp.ma_san_pham
       ${dieuKien}
       GROUP BY sp.ma_san_pham ORDER BY so_luong_ban DESC LIMIT 10`, thamSo
        );
        return rows;
    }
};

module.exports = SanPham;
