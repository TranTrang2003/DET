<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\PhongBan;

class RemindChamCong extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:remind-cham-cong';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Nhắc nhở quản lý chưa gửi chấm công
        $deadline = now()->endOfMonth()->subDays(3); // Hạn chót là 3 ngày trước cuối tháng
        
        if (now()->isSameDay($deadline)) {
            $phongBans = PhongBan::whereDoesntHave('chamCongs', function($query) {
                $query->whereMonth('thang', now()->month)
                    ->whereYear('thang', now()->year);
            })->get();
            
            foreach ($phongBans as $phongBan) {
                $quanLy = $phongBan->truongPhong;
                if ($quanLy) {
                    $quanLy->notify(new \App\Notifications\RemindChamCong($phongBan));
                }
            }
        }
    }
}
