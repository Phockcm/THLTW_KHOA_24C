# Sneaker Zone — Đồ án Web Shop Giày Thể Thao (Laravel 13)

Website bán giày thể thao xây dựng bằng **Laravel 13**, sử dụng **MySQL**, tích hợp đăng nhập mạng xã hội với **Laravel Socialite** và xác thực API bằng **Laravel Sanctum**.

## 1. Cấu trúc hệ thống (System Tree)

Dự án được tách rõ thành **2 thư mục chính ở ngoài cùng (`backend/` và `frontend/`)**, bên trong giữ đúng cây hệ thống chuẩn:

```text
thuchanhweb/
├── backend/                            # [BACKEND] Hệ thống Laravel 13 (API v1, Admin, POS, MySQL)
│   ├── app/
│   │   ├── Models/                     # 9 Eloquent Models (User, Category, Brand, Product, Coupon, Customer, Comment, Order, OrderDetail)
│   │   ├── Services/
│   │   │   └── OrderService.php        # Đặt hàng, khóa & trừ tồn kho, áp coupon, hoàn kho khi hủy đơn
│   │   ├── Providers/
│   │   │   └── AppServiceProvider.php  # View composer chia sẻ danh mục, hãng, số lượng giỏ hàng
│   │   └── Http/
│   │       ├── Middleware/
│   │       │   └── EnsureUserHasRole.php
│   │       ├── Controllers/
│   │       │   ├── Api/V1/             # REST API v1 (Auth + CRUD 9 bảng + get theo slug/code)
│   │       │   ├── Admin/              # Quản trị /admin & POS /admin/pos (Dashboard, Pos, Product, Order, Catalog, Customer, Comment, User)
│   │       │   └── Shop/               # Storefront controllers (Home, Shop, Cart, Checkout, Auth, Socialite)
│   │       ├── Requests/Api/V1/
│   │       └── Resources/Api/V1/
│   ├── config/
│   │   └── view.php                    # Nạp thêm đường dẫn view từ ../frontend/views
│   ├── database/
│   │   ├── migrations/                 # 9 bảng chính + SoftDeletes + color/custom_design + Sanctum
│   │   ├── factories/
│   │   └── seeders/                    # DatabaseSeeder & ShopSeeder
│   ├── public/
│   │   └── assets/admin/admin.css      # CSS độc lập cho trang quản trị /admin
│   ├── resources/views/
│   │   ├── layouts/admin.blade.php     # Layout quản trị riêng biệt
│   │   └── admin/                      # Views quản trị & POS (dashboard, pos, products, orders, catalog, customers, comments, users)
│   ├── routes/
│   │   ├── api.php                     # Toàn bộ REST API /api/v1/...
│   │   └── web.php                     # Storefront + Admin Panel + POS
│   ├── tests/Feature/                  # 38 PHPUnit Feature Tests
│   ├── artisan
│   └── composer.json
├── frontend/                           # [FRONTEND] Toàn bộ tầng giao diện cửa hàng khách hàng
│   ├── views/
│   │   ├── layouts/app.blade.php       # Layout cửa hàng (header kính mờ, mega-menu, tìm kiếm, nút Sáng/Tối, footer)
│   │   ├── partials/product-card.blade.php
│   │   └── pages/                      # home, shop, product (chọn size/màu/custom), cart, checkout (QR), order-success (in bill), auth/, account, contact
│   ├── assets/
│   │   ├── css/                        # Modular CSS + sneaker-theme.css (thể thao năng động + Dark Mode)
│   │   ├── js/                         # Header, overlays, slider, toasts
│   │   ├── fonts/
│   │   └── images/                     # hero-store.jpg, sneaker-1/2.jpg, vietcombank-qr.jpg
│   ├── resources/                      # Nguồn CSS/JS Vite
│   ├── package.json
│   └── vite.config.js
├── .gitignore
└── README.md
```

## 2. Yêu cầu môi trường

- PHP >= 8.3 (khuyến nghị XAMPP PHP 8.5, bật các extension: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip`, `intl`)
- Composer 2.x
- MySQL 8.x (hoặc MariaDB đi kèm XAMPP)
- Node.js >= 20 & npm (nếu build giao diện frontend với Vite)

## 2. Hướng dẫn cài đặt & khởi động đồ án

### Bước 1: Clone dự án và cài thư viện
```bash
git clone https://github.com/Phockcm/ThucHanhWeb.git
cd ThucHanhWeb/backend
composer install
php artisan storage:link
```
*(Trên Windows, liên kết thư mục assets của `frontend/` vào `backend/public/assets/frontend`:)*
```powershell
New-Item -ItemType Junction -Path "public\assets\frontend" -Target (Resolve-Path "..\frontend\assets").Path
```

### Bước 2: Cấu hình file `.env`
Sao chép file mẫu và tạo `APP_KEY`:
```bash
copy .env.example .env
php artisan key:generate
```

Mở file `.env` và kiểm tra thông tin kết nối MySQL (mặc định khớp với XAMPP):
```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sneaker_shop
DB_USERNAME=root
DB_PASSWORD=
```

### Bước 3: Bật MySQL và tạo database
1. Mở **XAMPP Control Panel** và bấm **Start** cho **MySQL** (bật thêm **Apache** nếu dùng phpMyAdmin).
2. Tạo database tên `sneaker_shop` trong phpMyAdmin (`http://localhost/phpmyadmin`) hoặc chạy lệnh:
```bash
mysql -u root -e "CREATE DATABASE IF NOT EXISTS sneaker_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### Bước 4: Chạy migration và tạo dữ liệu mẫu
```bash
php artisan migrate:fresh --seed
```
> Nếu PHP chưa có trong biến môi trường PATH trên Windows, thay `php` bằng đường dẫn đầy đủ, ví dụ: `E:\xampp\php\php.exe artisan migrate:fresh --seed`.

### Bước 5: Khởi động server Laravel
```bash
php artisan serve
```
Truy cập ứng dụng tại: **http://127.0.0.1:8000**

*(Tùy chọn — khi phát triển giao diện CSS/JS)* Mở thêm 1 terminal khác:
```bash
npm install
npm run dev
```

## 3. Tài khoản mẫu sau khi seed

| Vai trò | Email | Mật khẩu |
|---|---|---|
| Admin | `admin@sneakerzone.test` | `password` |
| Khách hàng | `test@example.com` | `password` |

Ngoài ra `ShopSeeder` tự động tạo sẵn danh mục giày, thương hiệu (Nike, Adidas, Puma, New Balance, Converse, Asics, Vans, Biti's), 40 sản phẩm, mã giảm giá (`WELCOME50K`, `SALE10`, `BLACKFRIDAY`), khách hàng, bình luận và đơn hàng mẫu.

## 4. Cấu trúc cơ sở dữ liệu (9 bảng chính)

| Bảng | Khóa ngoại (FK) | Hành vi khi xóa cha | Ghi chú |
|---|---|---|---|
| `users` | — | — | Hỗ trợ đăng nhập thường & Socialite (`provider`, `provider_id`, `avatar`, `role`, `is_active`) |
| `categories` | `parent_id` → `categories.id` | `SET NULL` | Hỗ trợ danh mục cha – con |
| `brands` | — | — | Thương hiệu giày |
| `products` | `category_id` → `categories.id`<br>`brand_id` → `brands.id` | `RESTRICT` | Có soft delete, giá gốc, giá khuyến mãi, size, màu, tồn kho |
| `coupons` | — | — | Mã giảm giá theo `%` hoặc số tiền cố định, giới hạn lượt & thời hạn |
| `customers` | `user_id` → `users.id` *(unique, nullable)* | `SET NULL` | Quan hệ 1-1 với `users`, hỗ trợ khách mua không cần tài khoản |
| `comments` | `product_id` → `products.id`<br>`user_id` → `users.id`<br>`parent_id` → `comments.id` | `CASCADE` | Bình luận, đánh giá 1–5 sao và phản hồi bình luận |
| `orders` | `customer_id` → `customers.id`<br>`coupon_id` → `coupons.id` *(nullable)* | `RESTRICT`<br>`SET NULL` | Lưu snapshot địa chỉ giao hàng, trạng thái thanh toán và đơn hàng |
| `order_details` | `order_id` → `orders.id`<br>`product_id` → `products.id` | `CASCADE`<br>`RESTRICT` | Lưu snapshot tên sản phẩm, size và đơn giá tại thời điểm mua |

## 5. Xác thực API (Sanctum) & Đăng nhập MXH (Socialite)

### API Sanctum (`/api/v1/auth/...`)
| Method | Endpoint | Mô tả | Yêu cầu Token |
|---|---|---|---|
| `POST` | `/api/v1/auth/register` | Đăng ký tài khoản mới, trả về token | Không |
| `POST` | `/api/v1/auth/login` | Đăng nhập bằng email & mật khẩu, trả về token | Không |
| `GET` | `/api/v1/auth/me` | Lấy thông tin người dùng hiện tại (kèm hồ sơ `customer`) | `Bearer <token>` |
| `PUT/PATCH` | `/api/v1/auth/me` | Cập nhật thông tin cá nhân (`name`, `email`, `avatar`) | `Bearer <token>` |
| `PUT/PATCH` | `/api/v1/auth/password` | Đổi mật khẩu (`current_password`, `password`, `password_confirmation`) | `Bearer <token>` |
| `DELETE` | `/api/v1/auth/me` | Xóa tài khoản hiện tại và thu hồi toàn bộ token | `Bearer <token>` |
| `POST` | `/api/v1/auth/logout` | Thu hồi token hiện tại | `Bearer <token>` |
| `POST` | `/api/v1/auth/logout-all` | Đăng xuất khỏi tất cả thiết bị | `Bearer <token>` |

Ví dụ đăng nhập và lấy thông tin tài khoản bằng `curl`:
```bash
# Đăng nhập lấy token
curl -X POST http://127.0.0.1:8000/api/v1/auth/login ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -d "{\"email\":\"admin@sneakerzone.test\",\"password\":\"password\"}"

# Gọi API cần xác thực (thay <TOKEN> bằng token nhận được)
curl http://127.0.0.1:8000/api/v1/auth/me ^
  -H "Accept: application/json" ^
  -H "Authorization: Bearer <TOKEN>"
```

### API CRUD cho 9 bảng (`/api/v1/...`)
Mỗi tài nguyên hỗ trợ đầy đủ 5 hành động chuẩn REST (`GET` danh sách, `POST` tạo mới, `GET /{id}` chi tiết, `PUT/PATCH /{id}` cập nhật, `DELETE /{id}` xóa):

| Tài nguyên | Đường dẫn | Quyền truy cập |
|---|---|---|
| Danh mục | `/api/v1/categories` | Xem công khai; thêm/sửa/xóa cần Token |
| Thương hiệu | `/api/v1/brands` | Xem công khai; thêm/sửa/xóa cần Token |
| Sản phẩm | `/api/v1/products` | Xem công khai; thêm/sửa/xóa cần Token |
| Bình luận | `/api/v1/comments` | Xem công khai; thêm/sửa/xóa cần Token |
| Mã giảm giá | `/api/v1/coupons` | Cần `Bearer <token>` |
| Khách hàng | `/api/v1/customers` | Cần `Bearer <token>` |
| Đơn hàng | `/api/v1/orders` | Cần `Bearer <token>` |
| Chi tiết đơn hàng | `/api/v1/order-details` | Cần `Bearer <token>` |
| Người dùng | `/api/v1/users` | Chỉ `admin` (`Bearer <token>`) |

Ngoài `/{id}`, API còn hỗ trợ tra cứu nhanh:
- `GET /api/v1/categories/slug/{slug}`, `GET /api/v1/brands/slug/{slug}`, `GET /api/v1/products/slug/{slug}`
- `GET /api/v1/coupons/code/{code}`, `GET /api/v1/orders/code/{code}`, `GET /api/v1/my-orders`

### Trang quản trị Web (`/admin`)
Đăng nhập bằng tài khoản `admin@sneakerzone.test` / `password` rồi truy cập **http://127.0.0.1:8000/admin** để xem thống kê, quản lý sản phẩm (có upload ảnh), duyệt/hủy đơn hàng (tự hoàn tồn kho & mã giảm giá), quản lý danh mục, thương hiệu và coupon.

### Đăng nhập mạng xã hội (Socialite)
Hỗ trợ 3 nhà cung cấp: `google`, `facebook`, `github`.
- Chuyển hướng đăng nhập: `GET /auth/{provider}/redirect`
- Callback: `GET /auth/{provider}/callback`

Điền thông tin OAuth vào file `.env` trước khi sử dụng:
```env
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI="${APP_URL}/auth/google/callback"

FACEBOOK_CLIENT_ID=
FACEBOOK_CLIENT_SECRET=
FACEBOOK_REDIRECT_URI="${APP_URL}/auth/facebook/callback"

GITHUB_CLIENT_ID=
GITHUB_CLIENT_SECRET=
GITHUB_REDIRECT_URI="${APP_URL}/auth/github/callback"
```

## 6. Chạy kiểm thử (PHPUnit)

```bash
php artisan test
```
