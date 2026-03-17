const express = require('express');
const router = express.Router();
const Banner = require('../models/Banner');

// GET /api/banner - Lấy danh sách banner
router.get('/', async (req, res) => {
    try {
        const banners = await Banner.layTatCa(true);
        res.json({ data: banners });
    } catch (error) {
        console.error('Lỗi lấy banner:', error);
        res.status(500).json({ loi: 'Lỗi server' });
    }
});

module.exports = router;
