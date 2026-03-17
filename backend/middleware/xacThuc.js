const jwt = require('jsonwebtoken');

// Xác thực token
function xacThuc(req, res, next) {
    const authHeader = req.headers['authorization'];
    const token = authHeader && authHeader.split(' ')[1]; // Bearer TOKEN

    if (!token) {
        return res.status(401).json({ loi: 'Chưa đăng nhập' });
    }

    jwt.verify(token, process.env.JWT_SECRET, (err, nguoiDung) => {
        if (err) return res.status(403).json({ loi: 'Token không hợp lệ' });
        req.nguoiDung = nguoiDung;
        next();
    });
}

// Kiểm tra quyền quản trị
function laQuanTri(req, res, next) {
    if (req.nguoiDung.vai_tro !== 'quan_tri') {
        return res.status(403).json({ loi: 'Không có quyền truy cập' });
    }
    next();
}

module.exports = { xacThuc, laQuanTri };
