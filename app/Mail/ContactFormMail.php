<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Address;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Khởi tạo một đối tượng tin nhắn mới.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Lấy thông tin tiêu đề và người gửi/trả lời.
     */
    public function envelope(): Envelope
    {
        // Đặt email của người gửi form làm Reply-To
        return new Envelope(
            subject: 'Yêu cầu Liên Hệ Mới từ Website A2QT',
            replyTo: [
                new Address($this->data['email'], $this->data['ho'] . ' ' . $this->data['ten']),
            ],
        );
    }

    /**
     * Lấy định dạng nội dung mail.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'emails.contact', // Tên view mail: resources/views/emails/contact.blade.php
            with: [
                'hoTen' => $this->data['ho'] . ' ' . $this->data['ten'],
                'emailNguoiGui' => $this->data['email'],
                'noiDung' => $this->data['phanhoi'],
            ],
        );
    }
}