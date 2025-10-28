<?php

namespace app\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HenPhongVanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ungVien;
    public $data;

    /**
     * Tạo instance mới.
     */
    public function __construct($ungVien, $data)
    {
        $this->ungVien = $ungVien;
        $this->data = $data;
    }

    /**
     * Cấu hình mail.
     */
    public function build()
    {
        return $this->subject('Thư mời phỏng vấn - ' . $this->data['vi_tri_ung_tuyen'])
            ->view('emails.hen_phong_van')
            ->with([
                'hoTen' => $this->data['ho_ten'],
                'viTri' => $this->data['vi_tri_ung_tuyen'],
                'ngayPhongVan' => $this->data['ngay_phong_van'],
            ]);
    }
}