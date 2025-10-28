<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrungTuyenMail extends Mailable
{
    use Queueable, SerializesModels;

    public $ungVien;
    public $data;

    public function __construct($ungVien, $data)
    {
        $this->ungVien = $ungVien;
        $this->data = $data;
    }

    public function build()
    {
        return $this->subject('Thông báo trúng tuyển - ' . $this->data['vi_tri_ung_tuyen'])
            ->view('emails.trung_tuyen')
            ->with([
                'hoTen' => $this->data['ho_ten'],
                'viTri' => $this->data['vi_tri_ung_tuyen'],
            ]);
    }
}