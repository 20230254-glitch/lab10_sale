==============================
README – LAB 10 PHP MVC (PDO)
CHỦ ĐỀ B: QUẢN LÝ BÁN HÀNG MINI
==============================

1. YÊU CẦU MÔI TRƯỜNG
--------------------
- PHP >= 8.0
- MySQL >= 5.7 hoặc MariaDB
- Web server: Apache (XAMPP / Laragon khuyến nghị)
- Trình duyệt: Chrome / Edge / Firefox

2. TÊN CƠ SỞ DỮ LIỆU
-------------------
Tên database: lab10_sales
Charset: utf8mb4
Collation: utf8mb4_unicode_ci

3. TÀI KHOẢN DATABASE
--------------------
User DB   : root
Password : (để trống) hoặc theo cấu hình máy

Có thể chỉnh lại trong file:
app/config/db.php

Ví dụ cấu hình:
----------------
$host = 'localhost:8888';
$dbname = 'lab10_sales';
$user = 'root';
$pass = '';

4. TẠO DATABASE VÀ BẢNG
----------------------
- Mở phpMyAdmin hoặc MySQL Client
- Chạy toàn bộ script SQL được cung cấp trong đề bài:

CREATE DATABASE lab10_sales ...
CREATE TABLE products ...
CREATE TABLE customers ...
CREATE TABLE orders ...
CREATE TABLE order_items ...

5. CẤU TRÚC THƯ MỤC CHẠY
-----------------------
Đặt project vào thư mục web server:

Ví dụ với XAMPP:
C:\xampp\htdocs\lab10_sales


Cấu trúc chính:
---------------
/public
    index.php   (Front Controller)
/app
    /controllers
    /models
    /views
    /core
    /config

6. ĐƯỜNG DẪN CHẠY ỨNG DỤNG
-------------------------
Mở trình duyệt và truy cập:

http://localhost:8888/lab10_sales/public/index.php

Trang chính sẽ tự động điều hướng theo Front Controller.

7. ROUTING CƠ BẢN
-----------------
- Danh sách sản phẩm:
  index.php?c=products&a=index

- Thêm sản phẩm:
  index.php?c=products&a=create

- Danh sách khách hàng:
  index.php?c=customers&a=index

- Tạo đơn hàng:
  index.php?c=orders&a=create

8. BẢO MẬT
----------
- Toàn bộ truy vấn SQL sử dụng PDO Prepared Statement
- Không nối chuỗi SQL với input người dùng
- Có validate dữ liệu đầu vào
- Có whitelist cho sort/dir
- Không hiển thị lỗi SQL ra giao diện

9. GHI CHÚ
----------
- Nếu gặp lỗi không kết nối DB, kiểm tra lại:
  + MySQL đã chạy chưa
  + Tên DB trong db.php
  + User/Password MySQL

- Dữ liệu mẫu có thể tự insert để test chức năng Orders.

==============================
END README
==============================
