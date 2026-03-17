const express = require('express');
const router = express.Router();
const XacThucController = require('../controllers/XacThucController');
const { xacThuc } = require('../middleware/xacThuc');

// Public
router.post('/dang-ky', XacThucController.dangKy);
router.post('/dang-nhap', XacThucController.dangNhap);

// Cần đăng nhập
router.get('/thong-tin', xacThuc, XacThucController.thongTin);
router.put('/cap-nhat', xacThuc, XacThucController.capNhat);
router.put('/doi-mat-khau', xacThuc, XacThucController.doiMatKhau);

module.exports = router;
