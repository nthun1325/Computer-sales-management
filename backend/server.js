require('dotenv').config({ path: __dirname + '/.env' });
const express = require('express');
const cors = require('cors');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware
app.use(cors());
app.use(express.json());
app.use(express.urlencoded({ extended: true }));

// Phục vụ file ảnh tĩnh
app.use('/uploads', express.static(path.resolve(__dirname, './uploads')));

// Routes
app.use('/api/xac-thuc', require('./routes/xacThuc'));
app.use('/api/san-pham', require('./routes/sanPham'));
app.use('/api/don-hang', require('./routes/donHang'));
app.use('/api/danh-muc', require('./routes/danhMuc'));
app.use('/api/thuong-hieu', require('./routes/thuongHieu'));
app.use('/api/admin', require('./routes/admin'));

// Route kiểm tra
app.get('/api', (req, res) => {
    res.json({
        ten: 'Computer Shop API',
        phien_ban: '1.0.0',
        endpoints: {
            xac_thuc: '/api/xac-thuc',
            san_pham: '/api/san-pham',
            don_hang: '/api/don-hang',
            danh_muc: '/api/danh-muc',
            thuong_hieu: '/api/thuong-hieu',
            admin: '/api/admin'
        }
    });
});

// 404
app.use((req, res) => {
    res.status(404).json({ loi: 'Không tìm thấy endpoint' });
});

// Error handler
app.use((err, req, res, next) => {
    console.error(err.stack);
    res.status(500).json({ loi: 'Lỗi server' });
});

const server = app.listen(PORT, () => {
    console.log(`API đang chạy tại http://localhost:${PORT}`);
    console.log(`Kiểm tra: http://localhost:${PORT}/api`);
});

server.on('error', (err) => {
    if (err.code === 'EADDRINUSE') {
        console.error(`Lỗi: Port ${PORT} đang bị chiếm. Hãy tắt process cũ trước.`);
    } else {
        console.error('Lỗi server:', err);
    }
    process.exit(1);
});

// Giữ process chạy
process.on('uncaughtException', (err) => {
    console.error('Uncaught Exception:', err);
});

process.on('unhandledRejection', (reason) => {
    console.error('Unhandled Rejection:', reason);
});
