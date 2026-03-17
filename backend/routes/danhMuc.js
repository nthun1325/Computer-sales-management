const express = require('express');
const router = express.Router();
const DanhMucController = require('../controllers/DanhMucController');

// Public
router.get('/', DanhMucController.danhSach);
router.get('/:ma', DanhMucController.chiTiet);

module.exports = router;
