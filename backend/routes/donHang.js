const express = require('express');
const router = express.Router();
const DonHangController = require('../controllers/DonHangController');
const { xacThuc, laQuanTri } = require('../middleware/xacThuc');

// Cần đăng nhập
router.post('/', xacThuc, DonHangController.datHang);
router.get('/', xacThuc, DonHangController.donHangCuaToi);
router.get('/:ma', xacThuc, DonHangController.chiTiet);

module.exports = router;
