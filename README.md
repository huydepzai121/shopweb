# Vietnamese Admin Dashboard

Hệ thống quản lý admin dashboard hiện đại với giao diện tiếng Việt, xây dựng trên Laravel 11 và Bootstrap 5.

## Tổng quan

Vietnamese Admin Dashboard là một ứng dụng quản lý doanh nghiệp toàn diện với các tính năng:

- **Quản lý đơn hàng**: Theo dõi, xử lý và cập nhật trạng thái đơn hàng
- **Quản lý sản phẩm**: Thêm, sửa, xóa sản phẩm với hình ảnh và thông tin chi tiết
- **Quản lý khách hàng**: Lưu trữ thông tin khách hàng cá nhân và doanh nghiệp
- **Quản lý shipper**: Theo dõi đội ngũ giao hàng và phân công đơn hàng
- **Quản lý người dùng**: Phân quyền với hệ thống roles và permissions
- **Multi-tenancy**: Hỗ trợ nhiều cửa hàng/tenant trên cùng một hệ thống

## Tính năng

### Giao diện
- ✅ Thiết kế hiện đại, flat UI với Bootstrap 5
- ✅ Font Inter với hỗ trợ tiếng Việt đầy đủ
- ✅ Responsive trên mọi thiết bị
- ✅ Dark/Light mode ready
- ✅ Design tokens: Primary #2E7AE6, 8px grid system

### Chức năng
- ✅ Xác thực người dùng (Login, Register, Forgot Password)
- ✅ Phân quyền với Spatie Permission
- ✅ CRUD đầy đủ cho tất cả modules
- ✅ Upload và quản lý file/hình ảnh
- ✅ Tìm kiếm và lọc dữ liệu
- ✅ Phân trang
- ✅ Audit logs

### Kỹ thuật
- ✅ Multi-tenancy với domain-based identification
- ✅ Soft deletes cho tất cả models
- ✅ Form validation với messages tiếng Việt
- ✅ API-ready architecture
- ✅ Unit và Feature tests

## Yêu cầu hệ thống

- PHP >= 8.2
- Composer >= 2.0
- Node.js >= 18.0
- MySQL >= 8.0 hoặc SQLite
- Git

## Cài đặt

### 1. Clone repository

```bash
git clone <repository-url>
cd laravel-web
```

### 2. Cài đặt dependencies

```bash
# PHP dependencies
composer install

# Node.js dependencies
npm install
```

### 3. Cấu hình môi trường

```bash
# Copy file .env mẫu
cp .env.example .env

# Tạo application key
php artisan key:generate
```

### 4. Cấu hình database

Chỉnh sửa file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shopweb
DB_USERNAME=root
DB_PASSWORD=
```

### 5. Chạy migrations và seeders

```bash
# Tạo tables
php artisan migrate

# Tạo dữ liệu mẫu
php artisan db:seed
```

### 6. Build assets

```bash
# Development
npm run dev

# Production
npm run build
```

### 7. Khởi động server

```bash
php artisan serve
```

Truy cập: http://localhost:8000

## Tài khoản mặc định

| Email | Mật khẩu | Vai trò |
|-------|----------|---------|
| admin@demo.com | password | Super Admin |
| manager@demo.com | password | Manager |
| staff@demo.com | password | Staff |

## Cấu trúc thư mục

```
laravel-web/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Admin/          # Admin controllers
│   │   └── Middleware/         # Custom middleware
│   ├── Models/                 # Eloquent models
│   ├── Policies/               # Authorization policies
│   ├── Services/               # Business logic services
│   └── Traits/                 # Reusable traits
├── config/                     # Configuration files
├── database/
│   ├── factories/              # Model factories
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── lang/
│   └── vi/                     # Vietnamese translations
├── resources/
│   ├── sass/                   # SCSS styles
│   ├── js/                     # JavaScript files
│   └── views/
│       ├── admin/              # Admin views
│       ├── auth/               # Authentication views
│       ├── components/         # Blade components
│       └── layouts/            # Layout templates
├── routes/
│   ├── web.php                 # Web routes
│   ├── auth.php                # Auth routes
│   └── tenant.php              # Tenant routes
└── tests/                      # Test files
```

## Công nghệ sử dụng

### Backend
- **Framework**: Laravel 11
- **PHP**: 8.2+
- **Database**: MySQL / SQLite
- **Authentication**: Laravel Breeze
- **Authorization**: Spatie Laravel Permission
- **Multi-tenancy**: Stancl Tenancy
- **Image Processing**: Intervention Image

### Frontend
- **CSS Framework**: Bootstrap 5.3
- **CSS Preprocessor**: SCSS/Sass
- **Build Tool**: Vite 5
- **JavaScript**: Vanilla JS + Alpine.js
- **Font**: Inter (Google Fonts)
- **Icons**: Heroicons (SVG)

### Development
- **Testing**: PHPUnit + Pest
- **Code Style**: Laravel Pint
- **Debug**: Laravel Debugbar

## Scripts

```bash
# Development server với hot reload
npm run dev

# Build production assets
npm run build

# Chạy tests
php artisan test

# Chạy code style fixer
./vendor/bin/pint

# Clear all caches
php artisan optimize:clear
```

## API Endpoints

API documentation sẽ được cập nhật sau khi hoàn thành API module.

## Đóng góp

1. Fork repository
2. Tạo feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Tạo Pull Request

## License

Dự án này được phân phối dưới giấy phép MIT. Xem file `LICENSE` để biết thêm chi tiết.

## Liên hệ

- **Email**: support@shopweb.local
- **Website**: https://shopweb.local
