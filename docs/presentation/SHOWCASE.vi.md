<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Tên miền cho BILLmanager"></p>

# Showcase: HiTechCloud Tên miền cho BILLmanager

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Module registrar cho BILLmanager 6, có liên hệ .vn, gia hạn và name server.

Tải về: [PowerPoint](hitechcloud-billmanager-domains-vi.pptx) · [PDF](hitechcloud-billmanager-domains-vi.pdf)

## Các đuôi tên miền qua một nhà cung cấp

| Trước đây | Với dự án này |
| --- | --- |
| Thông tin chủ thể phải gõ lại cho từng tên miền mới | Liên hệ chủ thể tạo một lần, lần sau dùng lại mã |
| Thanh toán lỗi dễ thành đặt trùng đơn đăng ký | Chạy lại không đặt lần hai; mỗi ngày hết hạn chỉ gia hạn một lần |
| Ngày hết hạn trong bảng lệch với thực tế | sync_item ghi ngày hết hạn và trạng thái thật |

## Các lệnh module xử lý

<img src="images/features-vi.png" alt="Đăng ký; Chuyển về; Gia hạn; Name server; Đồng bộ; Đóng dịch vụ">

## open đăng ký tên miền thế nào

<img src="images/flow-vi.png" alt="Liên hệ chủ thể → Kiểm tra tên → Đặt đơn và trả tiền → Kết thúc thao tác">

## install.sh chép những gì

| Thành phần | Nhiệm vụ |
| --- | --- |
| processing/pmhitechclouddomains | Tệp chạy mà BILLmanager gọi cho từng lệnh |
| etc/xml/ | billmgr_mod_pmhitechclouddomains.xml: mô tả module và form cấu hình |
| lib/ + vendor/ | hitechcloud-billmanager-core và SDK PHP HiTechCloud |
| install.sh, uninstall.sh | Chép vào /usr/local/mgr5 và xoá cache XML, hoặc gỡ ra |

## Cài lên BILLmanager 6

1. Đối chiếu SHA256SUMS, giải nén, chạy install.sh bằng root
2. Thêm module HiTechCloud Domains với OTE và token
3. Gán cho các đuôi tên miền và đặt giá bán

```bash
sha256sum -c SHA256SUMS
unzip hitechcloud-billmanager-domains-vX.Y.Z.zip
sh hitechcloud-billmanager-domains/install.sh

# Integration > Processing modules > Add
#   HiTechCloud Domains
#   Environment: OTE sandbox
#   API token: hbuat_...
```

## Tình trạng và giới hạn

- **Chưa chạy trên BILLmanager thật.** Đã kiểm bằng mô phỏng BILLmanager và một tên .com trên OTE. Hãy thử trên bản cài của bạn trước
- **Tên .vn cần hồ sơ pháp lý.** HiTechCloud yêu cầu bổ sung sau khi đặt đơn, trên my.hitechcloud.vn
- **Không tạm ngưng, không xoá.** User API không tạm ngưng hay xoá tên miền được; tạm ngưng chỉ đổi trạng thái BILLmanager
- **Chưa làm.** Nhập tên miền, whois, tải hồ sơ lên và trường riêng của từng đuôi

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-billmanager-domains-vi.pdf)
