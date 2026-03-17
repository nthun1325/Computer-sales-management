const express = require('express');
const router = express.Router();
const { xacThuc, laQuanTri } = require('../middleware/xacThuc');

// Controllers
const DonHangController = require('../controllers/DonHangController');
const NguoiDungController = require('../controllers/NguoiDungController');
const DanhMucController = require('../controllers/DanhMucController');
const ThuongHieuController = require('../controllers/ThuongHieuController');
const ThongKeController = require('../controllers/ThongKeController');

// Tất cả route admin cần đăng nhập + quyền quản trị
router.use(xacThuc, laQuanTri);

// Đơn hàng
router.get('/don-hang', DonHangController.tatCa);
router.put('/don-hang/:ma/trang-thai', DonHangController.capNhatTrangThai);

// Người dùng
router.get('/nguoi-dung', NguoiDungController.danhSach);
router.get('/nguoi-dung/:ma', NguoiDungController.chiTiet);
router.post('/nguoi-dung', NguoiDungController.them);
router.put('/nguoi-dung/:ma', NguoiDungController.capNhat);
router.delete('/nguoi-dung/:ma', NguoiDungController.xoa);

// Danh mục
router.get('/danh-muc', DanhMucController.danhSachAdmin);
router.post('/danh-muc', DanhMucController.them);
router.put('/danh-muc/:ma', DanhMucController.capNhat);
router.delete('/danh-muc/:ma', DanhMucController.xoa);

// Thương hiệu
router.post('/thuong-hieu', ThuongHieuController.them);
router.put('/thuong-hieu/:ma', ThuongHieuController.capNhat);
router.delete('/thuong-hieu/:ma', ThuongHieuController.xoa);

// Thống kê
router.get('/thong-ke/tong-quan', ThongKeController.tongQuan);
router.get('/thong-ke/doanh-thu', ThongKeController.doanhThuTheoThang);
router.get('/thong-ke/doanh-thu-ngay', ThongKeController.doanhThuTheoNgay);
router.get('/thong-ke/trang-thai', ThongKeController.trangThaiDon);
router.get('/thong-ke/san-pham-ban-chay', ThongKeController.sanPhamBanChay);
router.get('/thong-ke/top-khach-hang', ThongKeController.topKhachHang);
router.get('/thong-ke/don-hang-gan-day', ThongKeController.donHangGanDay);
router.get('/thong-ke/nguoi-dung', ThongKeController.nguoiDungTheoThang);

module.exports = router;
