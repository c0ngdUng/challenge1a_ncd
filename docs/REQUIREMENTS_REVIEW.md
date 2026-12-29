# Đối chiếu Challenge 1A với mã nguồn và bản triển khai

Ngày kiểm tra: **29/12/2026**, múi giờ Việt Nam (UTC+7).
Nguồn yêu cầu: toàn bộ nội dung `Challenge-1a.docx` do chủ dự án cung cấp.
Nguồn mã: giải nén `challenge1a_ncd.rar`; thư mục ứng dụng gốc nằm bên trong hai lớp
thư mục cùng tên `challenge1a_ncd`.

## 1. Kết luận và phạm vi

**Mã nguồn đã có đủ các nhóm chức năng được chấm điểm trong đề.** Bản bàn giao bổ sung
hướng dẫn cài đặt/triển khai, bộ kiểm thử và sửa một lỗi điều hướng nhỏ khi gửi lời nhắn
không hợp lệ. Không phát hiện nhóm chức năng chính bị thiếu trong phạm vi đã kiểm tra.

Không đồng nhất kết luận này với việc chắc chắn được 10/10 hoặc được giảng viên chấp nhận
mọi điều kiện nộp bài:

- URL được cung cấp là **Railway**, không phải Vercel. Có thể truy cập website public
  và đăng nhập cả bốn tài khoản theo đề.
- Đề gốc chỉ định **000webhost** và mẫu tên có dấu gạch dưới. Chủ dự án cho biết dịch vụ
  đó đã đóng cửa và dùng bản triển khai hiện tại để thay thế. Việc thay nền tảng và
  tên miền cần được giảng viên chấp nhận; kiểm thử phần mềm không quyết định điều này.
- Chủ dự án xác nhận trong lần bàn giao này: **push mã nguồn, không cần quay video demo**.
  Vì vậy video không phải hạng mục cần hoàn tất trước khi push. Gói RAR ban đầu không có MP4.

Website được kiểm tra:
https://challenge1-ncd-production-4187bc26.up.railway.app/?page=login

## 2. Ma trận toàn bộ tiêu chí

| Mục trong đề | Điểm | Triển khai và bằng chứng mã nguồn | Kết luận |
| --- | ---: | --- | --- |
| PHP, không sử dụng framework có sẵn | Điều kiện nền | `public/index.php` là front controller; `app/bootstrap.php`, `actions.php`, `pages.php` là helper/router tự viết. Không có Laravel/Symfony hay framework PHP được nhập vào. JS thuần, không cần Node khi chạy. | Đáp ứng |
| Database MySQL | Điều kiện nền | PDO với DSN `mysql:`, prepared statements; schema InnoDB/utf8mb4; Compose chỉ định `mysql:8.4`. | Đáp ứng về công nghệ; xem môi trường kiểm thử ở mục 6 |
| HTML/CSS, giao diện rõ ràng, sạch đẹp | 1 | 14 view PHP, stylesheet riêng, font tiếng Việt lưu local; sidebar, biểu mẫu có nhãn, bảng thành viên, thẻ bài tập/challenge. Trang login public đã được xem trực tiếp trong trình duyệt. CSS có các breakpoint 1200/1000/760/480px và reduced-motion. | Đáp ứng trong phạm vi đã xem; chưa phải kiểm thử trực quan mọi thiết bị |
| Deploy public trên 000webhost; tên `challenge1_<viết tắt>` | 1 | Website public Railway trả trang login và `/health` OK. `APP_NAME=challenge1_ncd`; hostname Railway dùng `challenge1-ncd-...`. Có Dockerfile, cấu hình Apache, Railway và hướng dẫn deploy. | Public deploy hoạt động; khác nhà cung cấp và dạng hostname so với đề, cần chấp thuận thay thế |
| Giáo viên thêm/sửa/xóa sinh viên; username, password, họ tên, email, điện thoại | 1 | `student_save` và `student_delete` trong `app/actions.php`; `views/student-form.php`, `views/users.php`; thao tác SQL giới hạn `role='student'`. Kiểm thử tạo tài khoản mới, sửa đủ năm trường, đăng nhập bằng mật khẩu mới và xóa tài khoản. | Đáp ứng |
| Sinh viên sửa thông tin của mình, trừ username/họ tên | 1 | `profile_save` chỉ cập nhật email/phone/password theo ID trong session. Username/họ tên hiển thị readonly; không được nhận để UPDATE dù request có gửi thêm. Khi đổi mật khẩu phải xác nhận mật khẩu hiện tại. | Đáp ứng ở giao diện và phía server |
| Mọi thành viên đã đăng nhập xem danh sách và chi tiết người khác; gửi/sửa/xóa tin nhắn | 2 | `users`/`profile` trong `app/pages.php`; `message_send`, `message_edit`, `message_delete` trong `actions.php`. Người sửa/xóa phải trùng `sender_id`. Hai vai trò đều được kiểm thử. | Đáp ứng |
| Giáo viên upload đề; sinh viên liệt kê và tải đề | 1 | `assignment_create`, `assignments`, `assignment`, `download&type=assignment`; upload qua `store_upload_record()`. Đã so sánh byte tải về với byte đã upload trên bản local. | Đáp ứng |
| Sinh viên upload bài làm cho bài tập tương ứng; chỉ giáo viên thấy danh sách bài làm | 1 | `submission_create` dùng `assignment_id` và ID sinh viên trong session. Nhánh sinh viên không truy vấn danh sách của lớp; chỉ lấy `$mine`. Download kiểm tra giáo viên/chủ sở hữu. UNIQUE `(assignment_id, student_id)` cho phép nộp lại thay file trước. | Đáp ứng; sinh viên vẫn xem/tải được bài của chính mình, không có danh sách của bạn khác |
| Giáo viên tạo challenge từ TXT thơ/văn; tên không dấu, một khoảng trắng giữa từ; nhập gợi ý; đáp án là tên file, không lưu đáp án riêng | 1 | `challenge_create`, `upload_file(..., true)`, bảng `challenges`. Giữ file gốc trong `storage/challenges/<32 ký tự hex>/<tên gốc>.txt`; DB chỉ giữ khóa thư mục ngẫu nhiên. Không có cột answer/filename/answer_hash; không lưu nội dung đáp án sinh viên đã nhập. | Đáp ứng theo cách hiểu tên file gốc chính là nơi chứa đáp án, không tạo bản lưu đáp án riêng |
| Sinh viên xem gợi ý, nhập đúng để nhận nội dung file | 1 | `challenge_guess` gọi `challenge_answer_path()`, đọc chính file khớp tên. Đoán sai không lộ nội dung; đoán đúng trả thơ/văn qua session một lần rồi xóa nội dung tạm. | Đáp ứng |
| Mã nguồn và database trên GitHub, code sạch | Đầu ra | Toàn bộ source, schema/seed, bản SQL gộp, fixture, README, test và báo cáo nằm trong repository. Các view đã tách dòng/thụt lề để dễ đọc; mã PHP trong view được giữ nguyên. | Bản bàn giao đã chuẩn bị đầy đủ |
| URL public + teacher1/teacher2/student1/student2 và mật khẩu quy định | Đầu ra | README có URL và đủ bốn tài khoản, mật khẩu `123456a@A`. Cả bốn đăng nhập thành công trên web public. Database lưu bcrypt, không lưu mật khẩu đăng nhập dạng rõ. | Đáp ứng |
| `<username>_demochallenge1.mp4` | Đầu ra | Không có trong file nén; chủ dự án yêu cầu không cần quay trong lần này. | Loại khỏi phạm vi theo xác nhận của chủ dự án |

**Lưu ý về điểm:** các tiêu chí kỹ thuật ngoài mục triển khai tương ứng 9 điểm trong
thang 10 điểm gốc và đã có bằng chứng chức năng. Mục triển khai 1 điểm có website public
hoạt động nhưng khác nền tảng/hostname. Đây là đối chiếu yêu cầu, không phải điểm do giảng viên chấm.

## 3. Phân tích kiến trúc và dữ liệu

### Luồng xử lý

`public/index.php` nạp bootstrap, đặt response headers/session, kiểm tra token biểu mẫu
với POST, yêu cầu đăng nhập rồi điều phối sang `handle_action()` hoặc `show_page()`.
Không suy ra quyền từ input vai trò do trình duyệt gửi lên; `teacher()` đọc người dùng
hiện tại từ database.

`app/bootstrap.php` tập trung kết nối PDO, truy vấn tham số, escape HTML, URL, thông báo,
kiểm tra dữ liệu và lưu file. `app/actions.php` xử lý các thay đổi dữ liệu;
`app/pages.php` lấy dữ liệu và tải tài liệu; `views/` hiển thị HTML.

### Bảy bảng

| Bảng | Dữ liệu và vai trò |
| --- | --- |
| `users` | Tài khoản, mật khẩu hash, liên hệ, role và `auth_version` để vô hiệu phiên cũ sau đổi/reset mật khẩu |
| `messages` | Người gửi/nhận, nội dung, thời gian tạo/sửa; xóa liên đới khi xóa sinh viên |
| `assignments` | Giáo viên giao bài, hướng dẫn, tên file đề, khóa lưu trữ, kích thước và hạn nộp |
| `submissions` | Bài tập, sinh viên, file bài làm; một bản hiện tại cho mỗi cặp sinh viên/bài tập |
| `challenges` | Giáo viên, tiêu đề, gợi ý, khóa thư mục ngẫu nhiên; không lưu tên file đáp án |
| `challenge_progress` | Số lượt đoán, thời gian giải được; không lưu đáp án sinh viên nhập |
| `login_limits` | Bộ đếm đăng nhập sai theo bucket IP/tên đăng nhập trong cửa sổ thời gian |

Khóa ngoại bảo đảm người gửi/người nhận, bài nộp và challenge tham chiếu đúng bản ghi.
Khi giáo viên xóa sinh viên, các bản ghi liên quan bị cascade; file bài nộp được dọn
trong `student_delete`. Hai tài khoản giáo viên không thể bị xóa bằng thao tác dành cho sinh viên.

### Các điểm đúng đáng chú ý

- Giáo viên sửa đủ năm trường của sinh viên, kể cả username và họ tên; việc cấm sửa
  hai trường đó chỉ áp dụng khi sinh viên tự sửa hồ sơ.
- Sinh viên không thể tự đổi `id`, `role`, username hoặc họ tên bằng `profile_save`.
- Lời nhắn là lời nhắn trên hồ sơ và được thành viên khác xem; giao diện thông báo rõ,
  không quảng bá thành hộp thư riêng tư.
- Sinh viên được tải bài của chính mình; danh sách bài làm của cả lớp nằm ở nhánh giáo viên.
- Hạn nộp là tính năng bổ sung: vẫn nhận bài muộn và gắn nhãn, không có yêu cầu phải khóa nộp trong đề.
- Upload thường tối đa 10 MB; TXT challenge tối đa 256 KB. Kiểm tra phần mở rộng/MIME,
  UTF-8 đối với văn bản, tên file và kích thước; file nằm ngoài document root.
- Challenge chấp nhận chữ ASCII/chữ số, một khoảng trắng giữa từ, `.txt` hoặc `.TXT`.
  Khi trả lời có thể bỏ đuôi và không phân biệt hoa/thường. Đây là sự thuận tiện thêm,
  vẫn đối chiếu bằng tên file gốc thay vì đáp án lưu riêng.
- Session challenge chỉ giữ ID và nội dung tác phẩm tạm thời, không giữ tên file hoặc lượt đoán.
- `database/challenge1_ncd.sql` khớp nội dung schema + seed, ngoài phần comment đầu file.
  Kích thước ba đề bài mẫu khớp dữ liệu seed: 508, 419 và 340 byte.

## 4. Thay đổi trong lần bàn giao

1. **Sửa quay về sai hồ sơ khi gửi lời nhắn lỗi.** Trước đây phần fallback dùng `id`
   nhưng form gửi lời nhắn chỉ có `recipient_id`; lỗi kiểm tra dữ liệu làm mất hồ sơ
   đích. Nay fallback chọn `recipient_id` cho `message_send` và có regression check.
2. **Định dạng lại 14 view HTML/PHP.** Tách cấu trúc thành nhiều dòng để dễ đọc và rà
   soát; không đổi các đoạn mã PHP trong view. Kiểm thử lại sau định dạng.
3. **Hoàn thiện README:** cách chạy Docker/PHP, import SQL và chép fixtures, migration,
   biến môi trường Railway, persistent volume, document root, tài khoản/URL nộp bài.
4. **Thêm kiểm thử tự động và CI:** suite chức năng chạy local, kiểm tra database/file,
   workflow Docker với PHP 8.4 và MySQL 8.4.
5. **Thêm bảng đối chiếu và bằng chứng kiểm thử** trong `docs/verification/`.

Không đưa `.env`, database/session đang chạy, mật khẩu hạ tầng, file bài nộp thực tế
hoặc log có cookie vào repository. Dữ liệu công khai bàn giao là bộ demo có trong source.

## 5. Kết quả kiểm tra đã thực hiện

| Nhóm | Kết quả | Bằng chứng |
| --- | --- | --- |
| Toàn bộ PHP, gồm test mới | 22 file không có lỗi cú pháp | Chạy `php -l` cho từng file |
| Kiểm thử chức năng local sau chỉnh sửa | **56/56 PASS** | `verification/local-results.json`, `tests/integration.py` |
| Kiểm tra database/file local | **20/20 PASS** | `verification/database-results.txt`, `tests/database.php` |
| Web public: bốn tài khoản, các trang, hồ sơ, đề bài và đăng xuất | **64/64 PASS** | `verification/live-results.json` |
| GitHub Actions: Docker PHP 8.4 + MySQL 8.4 | **PASS: 56 kiểm tra chức năng + 20 kiểm tra database/file** | [Run thành công](https://github.com/c0ngdUng/challenge1_ncd/actions/runs/52448644718), `verification/github-actions.txt` |
| `/health` trên web public | HTTP 200, `{"status":"ok"}` | Kiểm tra HTTP trực tiếp |
| Cookie web public | Secure, HttpOnly, SameSite=Lax | Response đăng nhập/trang public |
| Bản SQL bàn giao | Có schema/seed + fixtures; khởi tạo local thành công | `scripts/setup.php`, `database/` |

56 kiểm tra local gồm tạo/sửa/xóa sinh viên; xác minh đủ năm trường; tự sửa liên hệ
và mật khẩu; hết hiệu lực phiên cũ; hai vai trò gửi/sửa/xóa lời nhắn; giới hạn quyền
người gửi; tải đề đúng byte; nộp/nộp lại bài; giáo viên xem/tải bài; sinh viên khác bị
chặn tải bài; tạo/giải challenge; đoán sai/đúng; giới hạn trang giáo viên và token biểu mẫu.

64 kiểm tra web public gồm mỗi tài khoản đăng nhập, xem 4 trang chức năng, xem 4 hồ sơ,
xem 3 chi tiết bài tập đúng vai trò, tải 3 đề và đăng xuất. Chúng không tạo/sửa/xóa hồ
sơ, lời nhắn, bài tập, bài nộp hoặc challenge trên web public. Ba đề mẫu được tải thành
công với header attachment; bộ đếm độ dài văn bản trong lần kiểm tra public là số ký
tự UTF-8 đã giải mã, không phải kích thước byte ghi trong database.

## 6. Giới hạn xác minh và điều kiện vận hành

- Môi trường kiểm thử local của lần rà soát dùng **PHP 8.4.29 và MariaDB 11.8.9**, qua
  driver `pdo_mysql`. Không trình bày kết quả đó thành bằng chứng đã chạy MySQL 8.4.
  Sau đó workflow GitHub đã build và chạy thành công **Docker PHP 8.4 + MySQL 8.4**,
  gồm 56/56 kiểm tra chức năng và 20/20 kiểm tra database/file.
  [Run 52448644718](https://github.com/c0ngdUng/challenge1_ncd/actions/runs/52448644718)
  kiểm tra source commit `3b90cda844922c1176a9a2374204a9c4ea4401bb`;
  `verification/github-actions.txt` lưu trích xuất kết quả. Các commit sau chỉ bổ sung
  tài liệu không được trình bày thành source đã chạy ở run này.
- Không có quyền truy cập database Railway/biến môi trường/volume trong lần rà soát;
  chưa xác minh trực tiếp phiên bản DB production, quyền DB hay dữ liệu tồn tại sau restart.
- Kiểm thử ghi dữ liệu chạy trên stack local riêng. Với web public, đã xác minh các
  thao tác đọc, đăng nhập, tải đề và đăng xuất; không đánh đồng với kiểm thử mọi thao tác ghi trên production.
- Không có Git SHA từ web để khẳng định source nén khớp từng byte với bản đang deploy.
  Các kiểm tra public đánh giá hành vi quan sát được tại thời điểm kiểm tra.
- Push GitHub không tự chứng minh Railway đã deploy commit mới. Cần liên kết repository
  và deploy commit bàn giao để web dùng bản sửa điều hướng/định dạng mới.
- Giao diện được xem trực tiếp ở trang đăng nhập desktop, đồng thời rà CSS responsive
  và view theo vai trò. Chưa kiểm tra trực quan đầy đủ Safari/Firefox/mobile hay mọi trang.
- Phạm vi là đối chiếu chức năng đề và các kiểm tra phân quyền liên quan; không phải
  chứng nhận không còn mọi lỗ hổng bảo mật hoặc kiểm thử tải.
- Cần persistent volume cho `/data` và database để giữ file upload, challenge, session
  qua deploy. Các tài khoản mẫu công khai chỉ phù hợp dữ liệu demo.

## 7. Bàn giao theo phạm vi được chốt

- Repository nguồn chứa ứng dụng, database SQL, fixtures, tài liệu và kiểm thử.
- README chứa URL public cùng đủ hai tài khoản giáo viên và hai tài khoản sinh viên.
- Video không thực hiện theo xác nhận của chủ dự án.
- Điểm khác đề cần trình bày với giảng viên: Railway và hostname thay cho 000webhost.
