const db = require('../config/database');

const DonHang = {
    // Tạo đơn hàng mới (transaction)
    async taoMoi(duLieu, danhSachSP) {
        const conn = await db.getConnection();
        try {
            await conn.beginTransaction();

            const maDon = 'DH-' + new Date().toISOString().slice(0, 10).replace(/-/g, '') + '-' +
                Math.random().toString(16).slice(-6).toUpperCase();

            const [result] = await conn.query(
                `INSERT INTO don_hang (ma_nguoi_dung, ma_don, ho_ten, email, dien_thoai, dia_chi, ghi_chu, tam_tinh, phi_van_chuyen, giam_gia, tong_tien, phuong_thuc_thanh_toan)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)`,
                [duLieu.ma_nguoi_dung, maDon, duLieu.ho_ten, duLieu.email || null,
                duLieu.dien_thoai, duLieu.dia_chi, duLieu.ghi_chu || null,
                duLieu.tam_tinh, duLieu.phi_van_chuyen || 0, duLieu.giam_gia || 0,
                duLieu.tong_tien, duLieu.phuong_thuc_thanh_toan || 'tien_mat']
            );

            const maDonHang = result.insertId;

            for (const sp of danhSachSP) {
                await conn.query(
                    `INSERT INTO chi_tiet_don_hang (ma_don_hang, ma_san_pham, ten_san_pham, gia, so_luong, thanh_tien)
           VALUES (?, ?, ?, ?, ?, ?)`,
                    [maDonHang, sp.ma_san_pham, sp.ten_san_pham, sp.gia, sp.so_luong, sp.gia * sp.so_luong]
                );
                await conn.query(
                    'UPDATE san_pham SET so_luong = so_luong - ? WHERE ma_san_pham = ?',
                    [sp.so_luong, sp.ma_san_pham]
                );
            }

            await conn.commit();
            return maDonHang;
        } catch (err) {
            await conn.rollback();
            throw err;
        } finally {
            conn.release();
        }
    },

    // Lấy theo mã
    async layTheoMa(ma) {
        const [rows] = await db.query('SELECT * FROM don_hang WHERE ma_don_hang = ?', [ma]);
        return rows[0] || null;
    },

    // Chi tiết đơn hàng
    async layChiTiet(maDonHang) {
        const [rows] = await db.query(
            `SELECT ct.*, sp.hinh_anh, sp.duong_dan
       FROM chi_tiet_don_hang ct
       LEFT JOIN san_pham sp ON ct.ma_san_pham = sp.ma_san_pham
       WHERE ct.ma_don_hang = ?`, [maDonHang]
        );
        return rows;
    },

    // Đơn hàng theo người dùng
    async layTheoNguoiDung(maNguoiDung) {
        const [rows] = await db.query(
            'SELECT * FROM don_hang WHERE ma_nguoi_dung = ? ORDER BY ngay_tao DESC', [maNguoiDung]
        );
        return rows;
    },

    // Tất cả đơn hàng (admin, phân trang)
    async layTatCa(trang = 1, gioiHan = 20) {
        const batDau = (trang - 1) * gioiHan;
        const [rows] = await db.query(
            `SELECT dh.*, nd.ho_ten as ten_nguoi_dat
       FROM don_hang dh
       LEFT JOIN nguoi_dung nd ON dh.ma_nguoi_dung = nd.ma_nguoi_dung
       ORDER BY dh.ngay_tao DESC LIMIT ? OFFSET ?`, [gioiHan, batDau]
        );
        return rows;
    },

    // Lấy tất cả theo khoảng ngày
    async layTatCaTheoNgay(ngayBatDau = null, ngayKetThuc = null) {
        let dieuKien = "WHERE dh.trang_thai != 'da_huy'";
        const thamSo = [];
        if (ngayBatDau) { dieuKien += ' AND dh.ngay_tao >= ?'; thamSo.push(ngayBatDau); }
        if (ngayKetThuc) { dieuKien += ' AND dh.ngay_tao <= ?'; thamSo.push(ngayKetThuc); }
        const [rows] = await db.query(
            `SELECT dh.*, nd.ho_ten AS ten_khach
       FROM don_hang dh
       LEFT JOIN nguoi_dung nd ON dh.ma_nguoi_dung = nd.ma_nguoi_dung
       ${dieuKien} ORDER BY dh.ngay_tao DESC`, thamSo
        );
        return rows;
    },

    // Cập nhật trạng thái
    async capNhatTrangThai(ma, trangThai) {
        const [result] = await db.query(
            'UPDATE don_hang SET trang_thai = ? WHERE ma_don_hang = ?', [trangThai, ma]
        );
        return result.affectedRows;
    },

    // Thống kê doanh thu
    async thongKeDoanhThu(ngayBatDau = null, ngayKetThuc = null) {
        let dieuKien = "WHERE trang_thai != 'da_huy'";
        const thamSo = [];
        if (ngayBatDau) { dieuKien += ' AND ngay_tao >= ?'; thamSo.push(ngayBatDau); }
        if (ngayKetThuc) { dieuKien += ' AND ngay_tao <= ?'; thamSo.push(ngayKetThuc); }
        const [rows] = await db.query(
            `SELECT SUM(tong_tien) as doanh_thu, COUNT(*) as tong_don FROM don_hang ${dieuKien}`, thamSo
        );
        return rows[0];
    },

    // Đếm tổng
    async demTongSo() {
        const [rows] = await db.query('SELECT COUNT(*) as tong FROM don_hang');
        return rows[0].tong;
    },

    // Doanh thu theo tháng
    async doanhThuTheoThang(nam = null) {
        nam = nam || new Date().getFullYear();
        const [rows] = await db.query(
            `SELECT MONTH(ngay_tao) as thang, SUM(tong_tien) as doanh_thu, COUNT(*) as so_don
       FROM don_hang WHERE YEAR(ngay_tao) = ? AND trang_thai != 'da_huy'
       GROUP BY MONTH(ngay_tao) ORDER BY thang ASC`, [nam]
        );
        return rows;
    },

    // Doanh thu theo ngày
    async doanhThuTheoNgay(ngayBatDau, ngayKetThuc) {
        const [rows] = await db.query(
            `SELECT DATE(ngay_tao) as ngay, SUM(tong_tien) as doanh_thu, COUNT(*) as so_don
       FROM don_hang WHERE ngay_tao >= ? AND ngay_tao <= ? AND trang_thai != 'da_huy'
       GROUP BY DATE(ngay_tao) ORDER BY ngay ASC`, [ngayBatDau, ngayKetThuc]
        );
        return rows;
    },

    // Đếm theo trạng thái
    async demTheoTrangThai() {
        const [rows] = await db.query(
            'SELECT trang_thai, COUNT(*) as so_luong FROM don_hang GROUP BY trang_thai'
        );
        return rows;
    },

    // Top khách hàng
    async topKhachHang(gioiHan = 10) {
        const [rows] = await db.query(
            `SELECT nd.ho_ten, nd.email, COUNT(dh.ma_don_hang) as so_don, SUM(dh.tong_tien) as tong_chi_tieu
       FROM don_hang dh JOIN nguoi_dung nd ON dh.ma_nguoi_dung = nd.ma_nguoi_dung
       WHERE dh.trang_thai != 'da_huy'
       GROUP BY dh.ma_nguoi_dung ORDER BY tong_chi_tieu DESC LIMIT ?`, [gioiHan]
        );
        return rows;
    },

    // Đơn hàng gần đây
    async donHangGanDay(gioiHan = 10) {
        const [rows] = await db.query(
            `SELECT dh.*, nd.ho_ten as ten_nguoi_dat
       FROM don_hang dh LEFT JOIN nguoi_dung nd ON dh.ma_nguoi_dung = nd.ma_nguoi_dung
       ORDER BY dh.ngay_tao DESC LIMIT ?`, [gioiHan]
        );
        return rows;
    },

    // Giá trị trung bình
    async giaTriTrungBinh() {
        const [rows] = await db.query(
            "SELECT AVG(tong_tien) as trung_binh FROM don_hang WHERE trang_thai != 'da_huy'"
        );
        return rows[0].trung_binh || 0;
    },

    // Đơn hàng hôm nay
    async donHangHomNay() {
        const [rows] = await db.query(
            "SELECT COUNT(*) as so_don, SUM(tong_tien) as doanh_thu FROM don_hang WHERE DATE(ngay_tao) = CURDATE() AND trang_thai != 'da_huy'"
        );
        return rows[0];
    }
};

module.exports = DonHang;
