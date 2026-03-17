const express = require('express');
const router = express.Router();
const ThuongHieuController = require('../controllers/ThuongHieuController');

// Public
router.get('/', ThuongHieuController.danhSach);

module.exports = router;
