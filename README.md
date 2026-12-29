# Challenge 1A - Lớp mình

Ứng dụng quản lý một lớp học bằng PHP thuần và MySQL, không dùng framework.

## Thành phần

| Đường dẫn | Công dụng |
| --- | --- |
| app/ | Kết nối database, xác thực, phân quyền, xử lý dữ liệu và upload |
| views/ | Giao diện các trang |
| public/ | Document root; index.php, CSS, JavaScript, favicon và font local |
| database/schema.sql | Cấu trúc database |
| database/seed.sql | Bốn tài khoản và dữ liệu mẫu |
| database/challenge1_ncd.sql | Bản schema + seed gộp để import vào database trống |
| database/fixtures/ | File đề bài và tác phẩm tương ứng dữ liệu mẫu |
| scripts/setup.php | Tạo bảng, nâng cấp schema và khởi tạo dữ liệu/file mẫu |
| scripts/migrate.php | Nâng cấp schema của database đã tồn tại |
| scripts/seed_files.php | Đưa file mẫu vào storage khi setup |
| deploy/ | Cấu hình Apache, PHP và script khởi động Docker |
| storage/ | Nơi ứng dụng tạo upload và session khi chạy |
| .env.example | Cấu hình mẫu; sao chép thành .env trước khi chạy local |
| Dockerfile, compose.yaml | Chạy PHP/Apache và MySQL bằng Docker |
| railway.json | Cấu hình build và healthcheck cho Railway |

## Chức năng

- Giáo viên thêm, sửa, xóa sinh viên với username, mật khẩu, họ tên, email, điện thoại.
- Sinh viên sửa email, điện thoại và mật khẩu của mình; không tự sửa username/họ tên.
- Thành viên đã đăng nhập xem danh sách/hồ sơ và gửi lời nhắn trên hồ sơ người khác; chỉ người gửi sửa/xóa tin của mình.
- Giáo viên upload đề bài; sinh viên tải đề, nộp và nộp lại đúng bài tập.
- Chỉ giáo viên xem danh sách bài nộp cả lớp; sinh viên chỉ tải được bài của chính mình.
- Giáo viên tạo challenge bằng gợi ý và file TXT; sinh viên nhập đúng tên file để đọc nội dung. 


## Bốn tài khoản theo yêu cầu

| Vai trò | Tài khoản | Mật khẩu |
| --- | --- | --- |
| Giáo viên | teacher1 | 123456a@A |
| Giáo viên | teacher2 | 123456a@A |
| Sinh viên | student1 | 123456a@A |
| Sinh viên | student2 | 123456a@A |


## Quy tắc upload và challenge

Upload bài tập/bài nộp tối đa 10 MB, qua kiểm tra phần mở rộng và MIME từ nội dung.
Các định dạng cho phép: TXT, CSV, PDF, DOC/DOCX, XLS/XLSX, PPT/PPTX, ZIP, PNG, JPG/JPEG.
TXT/CSV cần UTF-8 hợp lệ; file challenge tối đa 256 KB.
Tên file challenge dùng chữ ASCII không dấu/chữ số, các từ cách nhau đúng một dấu cách, kết thúc .txt hoặc .TXT; tổng tên tối đa 255 byte.
Giữ nguyên tên file gốc; khi giải không phân biệt chữ hoa/thường và có thể kèm/bỏ đuôi .txt.
Tên file là đáp án duy nhất; database chỉ lưu mã thư mục ngẫu nhiên. File và session nằm ngoài public/.

## Bản triển khai public

Website: https://challenge1-ncd-production-4187bc26.up.railway.app/?page=login

Địa chỉ này thuộc **Railway**. Theo xác nhận của chủ dự án, Railway được dùng thay cho
000webhost trong đề do dịch vụ được chỉ định không còn sử dụng được.
Tên dự án vẫn là `challenge1_ncd`; tên miền tự sinh của Railway dùng dấu gạch ngang.
Việc giảng viên chấp nhận nền tảng/tên miền thay thế cần được xác nhận khi nộp bài.
Video demo nằm ngoài phạm vi lần bàn giao này theo yêu cầu của chủ dự án.

## Chạy bằng Docker (khuyến nghị)

Cần Docker Engine/Docker Desktop có Compose.

```sh
cp .env.example .env
```

Đặt `DB_PASSWORD` trong `.env` thành mật khẩu local của bạn, sau đó:

```sh
docker compose up -d --build
```

Mở http://127.0.0.1:8181. Lần khởi động đầu tạo database, bốn tài khoản, đề bài và
challenge mẫu. MySQL trong Compose chỉ mở trong mạng nội bộ Docker; không cần cài
PHP/MySQL trực tiếp trên máy. Theo dõi bằng `docker compose logs -f web`.
Dừng bằng `docker compose down`; thêm `-v` sẽ xóa dữ liệu local, chỉ dùng khi muốn làm lại từ đầu.

## Chạy bằng PHP CLI và MySQL có sẵn

Cần PHP 8.4 trở lên với `pdo_mysql`, `fileinfo`, cùng MySQL 8.0 trở lên.
Tạo database UTF-8 và một tài khoản MySQL cho ứng dụng, sao chép `.env.example`
thành `.env`, rồi điền `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
Port mặc định MySQL thường là `3306`; giá trị `3307` trong file mẫu cần đổi theo máy.

```sh
php scripts/setup.php
php -S 127.0.0.1:8181 -t public
```

Chỉ cấu hình `public/` làm document root. `.env`, `app/`, `database/` và `storage/`
phải nằm ngoài vùng phục vụ tệp tĩnh. PHP development server chỉ dùng cho local.

## Database bàn giao

`database/challenge1_ncd.sql` là bản gộp schema và dữ liệu mẫu để import vào
**database trống đã tạo sẵn**. Có thể import bằng MySQL CLI hoặc phpMyAdmin.
Không import bản mẫu chồng lên database đang có dữ liệu thực tế.

```sh
mysql -h 127.0.0.1 -u YOUR_DB_USER -p YOUR_DB_NAME < database/challenge1_ncd.sql
php scripts/setup.php
```

Bước setup sau import tạo file vật lý từ `database/fixtures/`. Nếu chỉ import SQL
mà không chạy setup/copy fixtures, các bản ghi file mẫu sẽ chưa tải được.
Nếu đã có database từ phiên bản cũ, `php scripts/migrate.php` thêm cột `auth_version`
mà không đặt lại mật khẩu hoặc xóa người dùng.

## Triển khai Railway

1. Tạo dịch vụ MySQL và dịch vụ web từ repository này, dùng Dockerfile tại thư mục gốc.
2. Truyền biến của dịch vụ MySQL sang web:
   `DB_HOST` ← `MYSQLHOST`, `DB_PORT` ← `MYSQLPORT`, `DB_DATABASE` ← `MYSQLDATABASE`,
   `DB_USERNAME` ← `MYSQLUSER`, `DB_PASSWORD` ← `MYSQLPASSWORD`.
   Dùng Railway variable references và mạng nội bộ giữa hai dịch vụ.
3. Đặt `APP_NAME=challenge1_ncd`, `APP_ENV=production`, `APP_URL` bằng URL public,
   `SESSION_SECURE=true`, `STORAGE_PATH=/data/storage`.
   Đặt `SEED_DEMO=true` nếu cần bốn tài khoản mẫu trên database mới.
4. Gắn persistent volume tại `/data`. File upload, file challenge và session cần
   volume để tồn tại sau lần deploy/restart. Database cũng cần lưu trữ bền vững riêng.
5. Tạo public domain, đặt target port **80** khớp Apache. `railway.json` khai báo
   healthcheck `/health`; câu trả lời mong đợi là `{"status":"ok"}`.
6. Kiểm tra cả bốn tài khoản, tải một đề bài, nộp lại bài và giải một challenge.

Không commit `.env`, mật khẩu database, session hoặc file nộp thực tế. Bốn tài khoản
trong tài liệu là tài khoản demo công khai theo đề, không dùng cho dữ liệu cá nhân thật.

## Kiểm tra tự động

Chỉ chạy suite có ghi dữ liệu trên **bản local với database dùng riêng cho kiểm thử**.
Suite tạo/sửa/xóa sinh viên kiểm thử và tạo bài tập/challenge; nó không dọn toàn bộ
bài tập/challenge đã tạo. Dùng một database mới cho mỗi lần chạy.

```sh
python3 tests/integration.py
docker compose exec -T web php tests/database.php
```

Suite Python chỉ dùng thư viện chuẩn và từ chối host không phải localhost.
`TEST_BASE_URL` mặc định là `http://127.0.0.1:8181`; có thể đổi port local.
Biến `TEST_RESULTS_PATH` tùy chọn ghi kết quả JSON, không ghi session/password.
Workflow `.github/workflows/verify.yml` build Dockerfile, chạy **PHP 8.4 + MySQL 8.4**
và kiểm tra chức năng cùng các bất biến dữ liệu trên stack dùng một lần.

Bảng đối chiếu toàn bộ đề, các giới hạn xác minh và kết quả bàn giao:
[docs/REQUIREMENTS_REVIEW.md](docs/REQUIREMENTS_REVIEW.md).

Kết quả đã chạy: [GitHub Actions PASS — PHP 8.4 + MySQL 8.4](https://github.com/c0ngdUng/challenge1_ncd/actions/runs/52448644718).
