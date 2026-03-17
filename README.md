# 🖥️ Hệ Thống Quản Lý Bán Máy Tính | Computer Sales Management System

![Node.js](https://img.shields.io/badge/Backend-Node.js-339933?style=flat&logo=node.js&logoColor=white)
![Express](https://img.shields.io/badge/Framework-Express.js-000000?style=flat&logo=express&logoColor=white)
![PHP](https://img.shields.io/badge/Frontend-PHP-777BB4?style=flat&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/Database-MySQL-4479A1?style=flat&logo=mysql&logoColor=white)
![JavaScript](https://img.shields.io/badge/Language-JavaScript-F7DF1E?style=flat&logo=javascript&logoColor=black)

> 🇻🇳 [Tiếng Việt](#-tiếng-việt) &nbsp;|&nbsp; 🇬🇧 [English](#-english)

---

# 🇻🇳 TIẾNG VIỆT

## 📋 Mục Lục
- [Giới thiệu](#-giới-thiệu)
- [Tính năng](#-tính-năng)
- [Công nghệ sử dụng](#-công-nghệ-sử-dụng)
- [Cấu trúc thư mục](#-cấu-trúc-thư-mục)
- [Cài đặt](#-cài-đặt)
- [Hướng dẫn sử dụng](#-hướng-dẫn-sử-dụng)
- [Đóng góp](#-đóng-góp)

---

## 📖 Giới Thiệu

**Computer Sales Management** là ứng dụng web quản lý bán hàng máy tính theo kiến trúc **MVC**, tách biệt rõ ràng giữa:
- **Backend:** Node.js + Express.js — cung cấp REST API
- **Frontend:** PHP — giao diện người dùng và trang quản trị

Hệ thống hỗ trợ quản lý sản phẩm, đơn hàng, người dùng, thương hiệu, danh mục và thống kê doanh thu. Ngoài ra còn tích hợp **chatbot** hỗ trợ khách hàng.

---

## ✨ Tính Năng

### 🛒 Quản Lý Sản Phẩm
- Thêm, sửa, xóa sản phẩm máy tính
- Upload hình ảnh sản phẩm (lưu tại `uploads/san_pham/`)
- Phân loại theo danh mục và thương hiệu
- Tìm kiếm, lọc sản phẩm

### 📦 Quản Lý Đơn Hàng
- Tạo và xử lý đơn hàng
- Theo dõi trạng thái đơn hàng
- Quản lý giỏ hàng (`CartController.php`)
- Lịch sử giao dịch

### 👥 Quản Lý Người Dùng
- Đăng ký / đăng nhập / xác thực tài khoản
- Phân quyền admin và khách hàng
- Quản lý hồ sơ tài khoản

### 🏷️ Danh Mục & Thương Hiệu
- CRUD danh mục sản phẩm (`DanhMuc`)
- CRUD thương hiệu (`ThuongHieu`)
- Quản lý banner trang chủ

### 📊 Thống Kê Doanh Thu
- Báo cáo doanh thu theo ngày / tháng / năm
- Thống kê sản phẩm bán chạy
- Giao diện quản trị trực quan

### 🤖 Chatbot Hỗ Trợ
- Chatbot tư vấn sản phẩm tích hợp tại `frontend/api/chatbot.php`

### 🔐 Xác Thực & Bảo Mật
- JWT / Session-based authentication
- Middleware xác thực (`xacThuc.js`) và upload file (`upload.js`)
- Route bảo vệ admin (`routes/admin.js`)

---

## 🛠️ Công Nghệ Sử Dụng

| Thành phần | Công nghệ |
|---|---|
| Backend | Node.js + Express.js |
| Frontend | PHP, HTML, CSS, JavaScript |
| Database | MySQL |
| Kiến trúc | MVC (Model - View - Controller) |
| Upload file | Multer (`middleware/upload.js`) |
| Xác thực | JWT + Middleware (`middleware/xacThuc.js`) |
| Chatbot | PHP (`frontend/api/chatbot.php`) |

---

## 📁 Cấu Trúc Thư Mục

```
Computer-sales-management/
│
├── backend/                          # 🟢 Backend Node.js
│   ├── config/
│   │   └── database.js               # Kết nối MySQL
│   ├── controllers/                  # Xử lý logic nghiệp vụ
│   │   ├── DanhMucController.js      # Danh mục sản phẩm
│   │   ├── DonHangController.js      # Đơn hàng
│   │   ├── NguoiDungController.js    # Người dùng
│   │   ├── SanPhamController.js      # Sản phẩm
│   │   ├── ThongKeController.js      # Thống kê doanh thu
│   │   ├── ThuongHieuController.js   # Thương hiệu
│   │   └── XacThucController.js      # Xác thực & phân quyền
│   ├── database/
│   │   └── ban_hang_may_tinh.sql     # Script khởi tạo database
│   ├── middleware/
│   │   ├── upload.js                 # Xử lý upload hình ảnh
│   │   └── xacThuc.js                # Middleware xác thực JWT
│   ├── models/                       # Tương tác với database
│   │   ├── DanhMuc.js
│   │   ├── DonHang.js
│   │   ├── NguoiDung.js
│   │   ├── SanPham.js
│   │   └── ThuongHieu.js
│   ├── routes/                       # Định nghĩa API routes
│   │   ├── admin.js
│   │   ├── banner.js
│   │   ├── danhMuc.js
│   │   ├── donHang.js
│   │   ├── sanPham.js
│   │   ├── thuongHieu.js
│   │   └── xacThuc.js
│   ├── uploads/
│   │   └── san_pham/                 # Hình ảnh sản phẩm
│   ├── .env                          # Biến môi trường
│   ├── package.json
│   └── server.js                     # Entry point backend
│
└── frontend/                         # 🔵 Frontend PHP
    ├── admin/
    │   └── index.php                 # Trang quản trị
    ├── api/
    │   └── chatbot.php               # API chatbot hỗ trợ
    ├── config/
    │   └── config.php                # Cấu hình kết nối API
    ├── controllers/
    │   ├── AdminController.php       # Xử lý trang admin
    │   ├── AuthController.php        # Xác thực người dùng
    │   ├── CartController.php        # Giỏ hàng
    │   ├── OrderController.php       # Đặt hàng
    │   └── ProductController.php     # Hiển thị sản phẩm
    ├── helpers/
    │   ├── api_client.php            # Gọi REST API backend
    │   └── functions.php             # Hàm tiện ích dùng chung
    ├── views/                        # Giao diện người dùng
    │   ├── account/                  # Trang tài khoản
    │   ├── admin/                    # Views quản trị
    │   ├── auth/                     # Đăng nhập / Đăng ký
    │   ├── cart/                     # Giỏ hàng
    │   ├── errors/                   # Trang lỗi (404, 500...)
    │   ├── home/                     # Trang chủ
    │   ├── layouts/                  # Layout chung (header, footer)
    │   ├── orders/                   # Trang đơn hàng
    │   ├── pages/                    # Các trang tĩnh
    │   └── products/                 # Trang sản phẩm
    └── index.php                     # Entry point frontend
```

---

## 🚀 Cài Đặt

### Yêu Cầu Hệ Thống
- Node.js >= 16.x
- PHP >= 7.4
- MySQL >= 5.7
- Apache (XAMPP / WAMP / LAMP)
- npm hoặc yarn

### Bước 1 — Clone repository
```bash
git clone https://github.com/nthun1325/Computer-sales-management.git
cd Computer-sales-management
```

### Bước 2 — Cài đặt Backend (Node.js)
```bash
cd backend
npm install
```

Tạo file `.env` trong thư mục `backend/`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=ban_hang_may_tinh
PORT=3000
JWT_SECRET=your_secret_key_here
```

Import database:
```bash
mysql -u root -p ban_hang_may_tinh < database/ban_hang_may_tinh.sql
```

Chạy backend:
```bash
node server.js
# hoặc tự động reload khi có thay đổi:
npx nodemon server.js
```
> Backend chạy tại: `http://localhost:3000`

### Bước 3 — Cài đặt Frontend (PHP)
Sao chép thư mục `frontend/` vào web server:
```bash
# XAMPP (Windows)
cp -r frontend/ C:/xampp/htdocs/computer-sales/

# LAMP (Linux)
cp -r frontend/ /var/www/html/computer-sales/
```

Kiểm tra file `frontend/config/config.php` và đảm bảo URL API trỏ đúng backend:
```php
define('API_URL', 'http://localhost:3000');
```

Khởi động Apache trong XAMPP rồi truy cập:
```
http://localhost/computer-sales
```

---

## 📌 Hướng Dẫn Sử Dụng

| Bước | Hành động |
|---|---|
| 1 | Chạy `node server.js` trong thư mục `backend/` |
| 2 | Bật Apache trong XAMPP Control Panel |
| 3 | Truy cập `http://localhost/computer-sales` |
| 4 | Đăng nhập với tài khoản **admin** để quản lý hệ thống |
| 5 | Vào `/admin` để quản lý sản phẩm, đơn hàng, người dùng, thống kê |

---

## 🤝 Đóng Góp

1. Fork repository này
2. Tạo branch mới: `git checkout -b feature/ten-tinh-nang`
3. Commit: `git commit -m "Thêm tính năng XYZ"`
4. Push: `git push origin feature/ten-tinh-nang`
5. Mở Pull Request

---
---

# 🇬🇧 ENGLISH

## 📋 Table of Contents
- [Introduction](#-introduction)
- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Project Structure](#-project-structure)
- [Installation](#-installation)
- [Usage](#-usage)
- [Contributing](#-contributing)
- [Author](#-author)

---

## 📖 Introduction

**Computer Sales Management** is a web application built with an **MVC architecture**, clearly separating:
- **Backend:** Node.js + Express.js — provides a REST API
- **Frontend:** PHP — user interface and admin dashboard

The system supports product management, order handling, user management, brand/category management, and revenue statistics. It also features an integrated **chatbot** for customer support.

---

## ✨ Features

### 🛒 Product Management
- Add, edit, and delete computer products
- Upload product images (stored in `uploads/san_pham/`)
- Categorize by category and brand
- Search and filter products

### 📦 Order Management
- Create and process orders
- Track order status
- Shopping cart management (`CartController.php`)
- Transaction history

### 👥 User Management
- Register / login / account verification
- Admin and customer role-based access
- User profile management

### 🏷️ Category & Brand Management
- Full CRUD for product categories (`DanhMuc`)
- Full CRUD for brands (`ThuongHieu`)
- Homepage banner management

### 📊 Revenue Statistics
- Revenue reports by day / month / year
- Best-selling products stats
- Visual admin dashboard

### 🤖 Chatbot Support
- Customer support chatbot at `frontend/api/chatbot.php`

### 🔐 Authentication & Security
- JWT / Session-based authentication
- Auth middleware (`xacThuc.js`) and file upload middleware (`upload.js`)
- Protected admin routes (`routes/admin.js`)

---

## 🛠️ Tech Stack

| Component | Technology |
|---|---|
| Backend | Node.js + Express.js |
| Frontend | PHP, HTML, CSS, JavaScript |
| Database | MySQL |
| Architecture | MVC (Model - View - Controller) |
| File Upload | Multer (`middleware/upload.js`) |
| Authentication | JWT + Middleware (`middleware/xacThuc.js`) |
| Chatbot | PHP (`frontend/api/chatbot.php`) |

---

## 📁 Project Structure

```
Computer-sales-management/
│
├── backend/                          # 🟢 Node.js Backend
│   ├── config/
│   │   └── database.js               # MySQL connection
│   ├── controllers/                  # Business logic handlers
│   │   ├── DanhMucController.js      # Category management
│   │   ├── DonHangController.js      # Order management
│   │   ├── NguoiDungController.js    # User management
│   │   ├── SanPhamController.js      # Product management
│   │   ├── ThongKeController.js      # Revenue statistics
│   │   ├── ThuongHieuController.js   # Brand management
│   │   └── XacThucController.js      # Auth & authorization
│   ├── database/
│   │   └── ban_hang_may_tinh.sql     # Database initialization script
│   ├── middleware/
│   │   ├── upload.js                 # Image upload handler
│   │   └── xacThuc.js                # JWT auth middleware
│   ├── models/                       # Database models
│   │   ├── DanhMuc.js
│   │   ├── DonHang.js
│   │   ├── NguoiDung.js
│   │   ├── SanPham.js
│   │   └── ThuongHieu.js
│   ├── routes/                       # API route definitions
│   │   ├── admin.js
│   │   ├── banner.js
│   │   ├── danhMuc.js
│   │   ├── donHang.js
│   │   ├── sanPham.js
│   │   ├── thuongHieu.js
│   │   └── xacThuc.js
│   ├── uploads/
│   │   └── san_pham/                 # Product image storage
│   ├── .env                          # Environment variables
│   ├── package.json
│   └── server.js                     # Backend entry point
│
└── frontend/                         # 🔵 PHP Frontend
    ├── admin/
    │   └── index.php                 # Admin dashboard
    ├── api/
    │   └── chatbot.php               # Chatbot support API
    ├── config/
    │   └── config.php                # API connection config
    ├── controllers/
    │   ├── AdminController.php       # Admin page handler
    │   ├── AuthController.php        # User authentication
    │   ├── CartController.php        # Shopping cart
    │   ├── OrderController.php       # Order placement
    │   └── ProductController.php     # Product display
    ├── helpers/
    │   ├── api_client.php            # REST API client
    │   └── functions.php             # Shared utility functions
    ├── views/                        # User interface views
    │   ├── account/                  # Account pages
    │   ├── admin/                    # Admin views
    │   ├── auth/                     # Login / Register
    │   ├── cart/                     # Shopping cart
    │   ├── errors/                   # Error pages (404, 500...)
    │   ├── home/                     # Homepage
    │   ├── layouts/                  # Shared layouts (header, footer)
    │   ├── orders/                   # Order pages
    │   ├── pages/                    # Static pages
    │   └── products/                 # Product pages
    └── index.php                     # Frontend entry point
```

---

## 🚀 Installation

### Requirements
- Node.js >= 16.x
- PHP >= 7.4
- MySQL >= 5.7
- Apache (XAMPP / WAMP / LAMP)
- npm or yarn

### Step 1 — Clone the repository
```bash
git clone https://github.com/nthun1325/Computer-sales-management.git
cd Computer-sales-management
```

### Step 2 — Set up Backend (Node.js)
```bash
cd backend
npm install
```

Create a `.env` file inside `backend/`:
```env
DB_HOST=localhost
DB_USER=root
DB_PASS=
DB_NAME=ban_hang_may_tinh
PORT=3000
JWT_SECRET=your_secret_key_here
```

Import the database:
```bash
mysql -u root -p ban_hang_may_tinh < database/ban_hang_may_tinh.sql
```

Start the backend:
```bash
node server.js
# or with auto-reload:
npx nodemon server.js
```
> Backend runs at: `http://localhost:3000`

### Step 3 — Set up Frontend (PHP)
Copy the `frontend/` folder to your web server:
```bash
# XAMPP (Windows)
cp -r frontend/ C:/xampp/htdocs/computer-sales/

# LAMP (Linux)
cp -r frontend/ /var/www/html/computer-sales/
```

Check `frontend/config/config.php` and make sure the API URL points to the backend:
```php
define('API_URL', 'http://localhost:3000');
```

Start Apache in XAMPP, then visit:
```
http://localhost/computer-sales
```

---

## 📌 Usage

| Step | Action |
|---|---|
| 1 | Run `node server.js` inside the `backend/` folder |
| 2 | Start Apache in XAMPP Control Panel |
| 3 | Visit `http://localhost/computer-sales` |
| 4 | Login with an **admin** account to manage the system |
| 5 | Go to `/admin` to manage products, orders, users, and statistics |

---

## 🤝 Contributing

1. Fork this repository
2. Create a branch: `git checkout -b feature/your-feature`
3. Commit: `git commit -m "Add feature XYZ"`
4. Push: `git push origin feature/your-feature`
5. Open a Pull Request

---

## 👤 Author

**nthun1325**  
🔗 GitHub: [https://github.com/nthun1325](https://github.com/nthun1325)

---

> ⭐ Nếu project hữu ích, hãy để lại một **Star** để ủng hộ nhé!  
> ⭐ If you find this project helpful, please give it a **Star**!
