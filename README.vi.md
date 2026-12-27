# Registrar tên miền HiTechCloud cho BILLmanager 6

[English](README.md) · Thuộc bộ [module HiTechCloud cho BILLmanager](https://github.com/hitechcloudvn/hitechcloud-billmanager-core)

Module registrar **`pmhitechclouddomains`** cho ISPsystem BILLmanager 6 (loại sản phẩm `domain`): đăng ký, chuyển về và gia hạn tên miền .vn và quốc tế trên tài khoản đại lý my.hitechcloud.vn qua HiTechCloud User API công khai.

## Cài đặt

1. Tải `hitechcloud-billmanager-domains-vX.Y.Z.zip` ở [Releases](../../releases), đối chiếu `SHA256SUMS`, giải nén trên máy BILLmanager và chạy `sh hitechcloud-billmanager-domains/install.sh` bằng root. Script chép `processing/pmhitechclouddomains`, `etc/xml/billmgr_mod_pmhitechclouddomains.xml` và `lib/hitechcloud-billmanager-domains/` vào `/usr/local/mgr5` rồi xoá cache XML của BILLmanager.
2. BILLmanager: *Integration → Processing modules → Add → HiTechCloud Domains*. Điền cấu hình bên dưới; *Check connection* gọi `GET /details`.
3. Gán module cho các vùng tên miền (biểu giá loại *Domain names*) và đặt giá bán.

## Cấu hình

| Cấu hình | Ý nghĩa |
|---|---|
| Environment | *Production* (`api.hitechcloud.vn`) hoặc *OTE sandbox* (`ote.hitechcloud.vn`: đọc tài khoản thật, mọi đặt mua/thanh toán chỉ mô phỏng). Nên bắt đầu bằng OTE. |
| API token | Token cá nhân `hbuat_…` tạo trên my.hitechcloud.vn (nên dùng; bắt buộc khi bật 2FA). BILLmanager lưu ở dạng mã hoá. |
| Email / Password | Chỉ khi không dùng token. Mỗi lần BILLmanager gọi là một tiến trình mới nên mật khẩu nghĩa là đăng nhập mỗi lần (bị giới hạn tần suất). |
| Pay from account credit | Trả hoá đơn HiTechCloud (đặt mua, gia hạn, nâng cấp) bằng số dư. Tắt: tự trả trên my.hitechcloud.vn rồi chạy lại thao tác. |
| Suspension | Khi User API không tạm ngưng được: báo lỗi kèm việc, hoặc chỉ đổi trạng thái trong BILLmanager. |
| Create contacts | Tạo liên hệ chủ thể trên my.hitechcloud.vn từ liên hệ tên miền của BILLmanager (một lần, mã lưu làm mã ngoài của liên hệ). Tắt: tên miền dùng liên hệ mặc định của tài khoản bạn. |

Mặc định *Suspension* với tên miền là "chỉ trong BILLmanager": User API không tạm ngưng được tên miền.

## Ánh xạ lệnh

| Lệnh BILLmanager | HiTechCloud User API | Hoàn tất |
|---|---|---|
| `open` (đăng ký) | `POST /contact` (chủ thể, một lần) → `POST /domain/lookup` (còn trống, mã TLD) → `POST /domain/order` `action=register`, name server, liên hệ → `POST /invoice/{id}/credit`. Chạy lại không đặt mua lần hai | `domain.open` |
| `transfer` | như trên với `action=transfer` và mã EPP từ tham số dịch vụ `auth_code` | `domain.open` |
| `prolong` | `POST /domain/{id}/renew` (số năm = kỳ / 12) + trả bằng số dư, mỗi ngày hết hạn một lần | `service.postprolong` |
| `update_ns` | `PUT /domain/{id}/ns` (tham số `ns0`…`ns9`) | không |
| `cancel_prolong` | `PUT /domain/{id}/autorenew` tắt | không |
| `close` | `PUT /domain/{id}/autorenew` tắt — **User API không xoá được tên miền**; tên miền tự hết hạn | `service.postclose` |
| `suspend` / `resume` | User API không có → chỉ trong BILLmanager (mặc định) hoặc báo lỗi | `service.postsuspend` / `service.postresume` |
| `sync_item` | `GET /domain/{id}`: ngày hết hạn và trạng thái | `service.setexpiredate`, `service.setstatus` |
| `get_contact_type` | owner, admin, tech, bill; bắt buộc name server; bắt buộc mã EPP khi chuyển về | stdout |
| `check_connection`, `tune_connection`, `setparam` | `GET /details` / danh sách chọn / không có gì để gửi | `service.postsetparam` |

## Ghi chú và giới hạn

1. Tên miền .vn cần giấy tờ của chủ thể; HiTechCloud yêu cầu bổ sung trên my.hitechcloud.vn sau khi đặt.
2. Hoá đơn gốc chưa trả được thì thao tác báo lỗi kèm lý do (BILLmanager tự chạy lại); hãy nạp thêm số dư.
3. Chưa làm: `import` tên miền, `whois` (BILLmanager dùng whois riêng), lệnh tải/xác minh giấy tờ, trường riêng theo TLD.
4. **Chưa chạy trên BILLmanager thật** (phần mềm thương mại; bản thử phải cài trên máy chủ riêng, hiện không có máy). Đã kiểm bằng mô phỏng giao thức của lõi và trên OTE (bên dưới). Hãy thử trên BILLmanager của bạn với môi trường OTE trước.

## Đã kiểm thử

1. CI: chạy chính chương trình module như BILLmanager chạy, với BILLmanager mô phỏng (CSDL SQLite có các cột của BILLmanager, `mgrctl` giả) và User API giả có trạng thái: đăng ký kèm tạo liên hệ, chạy lại không đặt lần hai, chuyển về có mã EPP, gia hạn mỗi kỳ một lần, name server, đồng bộ, đóng, chế độ tạm ngưng, tên miền đã có người đăng ký.
2. OTE: 27/12/2026, một tên .com mới: `open` (tạo liên hệ, `service_profile2processingmodule.edit`, đặt mua, thanh toán, `domain.open`), `sync_item` (ngày hết hạn + trạng thái 2), `prolong`, `update_ns`, `close` (tắt tự gia hạn) chạy được với OTE API thật; `suspend`/`resume` bị từ chối đúng thiết kế với cấu hình "fail" dùng khi thử.

## Giấy phép

MIT
