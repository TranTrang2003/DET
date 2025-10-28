<?php

namespace App\Events;

use App\Models\UngVien;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow; // Dùng ShouldBroadcastNow để không cần queue
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Queue\SerializesModels;

class NewApplicant implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $ungVien;
    public $url;

    public function __construct(UngVien $ungVien)
    {
        $this->ungVien = $ungVien;
        // URL tới trang chi tiết ứng viên (đã có route sẵn)
        $this->url = route('admin.ung-vien.show', $ungVien->id);
    }

    public function broadcastOn()
    {
        return new Channel('applicants'); // public channel
    }

    public function broadcastAs()
    {
        return 'new.applicant';
    }

    public function broadcastWith(): array
    {
        return [
            'ungVien' => [
                'id' => $this->ungVien->id,
                'ho_ten' => $this->ungVien->ho_ten,
                'vi_tri_ung_tuyen' => $this->ungVien->vi_tri_ung_tuyen,
            ],
            'url' => $this->url,
        ];
    }
}