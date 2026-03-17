const express = require('express');
const router = express.Router();
const SanPhamController = require('../controllers/SanPhamController');
const { xacThuc, laQuanTri } = require('../middleware/xacThuc');
const upload = require('../middleware/upload');

// Public
router.get('/', SanPhamController.danhSach);
router.get('/noi-bat', SanPhamController.noiBat);
router.get('/moi-nhat', SanPhamController.moiNhat);
router.get('/:ma', SanPhamController.chiTiet);

// Admin
router.post('/', xacThuc, laQuanTri, upload.single('hinh_anh'), SanPhamController.them);
router.put('/:ma', xacThuc, laQuanTri, upload.single('hinh_anh'), SanPhamController.capNhat);
router.delete('/:ma', xacThuc, laQuanTri, SanPhamController.xoa);

module.exports = router;
