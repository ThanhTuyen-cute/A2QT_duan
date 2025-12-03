{{-- resources/views/emails/contact.blade.php --}}

<x-mail::message>
# Yêu Cầu Liên Hệ Mới

Bạn đã nhận được một yêu cầu liên hệ từ khách hàng qua form trên website.

**Thông tin chi tiết:**

- **Họ Tên:** {{ $hoTen }}
- **Email:** {{ $emailNguoiGui }}

<x-mail::panel>
**Nội dung phản hồi:**

{{ $noiDung }}
</x-mail::panel>   

<x-mail::button :url="'mailto:' . $emailNguoiGui">
Trả Lời Khách Hàng Này
</x-mail::button>

Trân trọng,
Hệ thống A2QT Shop.
</x-mail::message>