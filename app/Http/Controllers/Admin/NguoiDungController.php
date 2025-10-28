<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\NhanVien;
use App\Models\ChucVu;
use App\Models\PhongBan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class NguoiDungController extends Controller
{
    /** 📋 Hiển thị danh sách người dùng */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $phongBanId = $request->input('phong_ban_id');
        $phongBans = PhongBan::has('user')->with('user')->get();
        $trangThai = $request->input('trang_thai');

        $query = User::with(['nhanVien.phongBan', 'nhanVien.chucVu']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->orWhere('email', 'like', "%$search%")
                    ->orWhereHas('nhanVien', function ($nv) use ($search) {
                        $nv->where('ma_nhan_vien', 'like', "%$search%")
                           ->orWhere('ho_ten', 'like', "%$search%");
                    });
            });
        }

        if ($phongBanId) {
            $query->whereHas('nhanVien', function ($nv) use ($phongBanId) {
                $nv->where('phong_ban_id', $phongBanId);
            });
        }

        if ($trangThai !== null && $trangThai !== '') {
            $query->where('is_active', $trangThai);
        }

        $users = $query->paginate(10);
        $tongNguoiDung = User::count();
        $dangHoatDong = User::where('is_active', 1)->count();
        $daKhoa = User::where('is_active', 0)->count();

        return view('admin.nguoi-dung.index', compact(
            'users', 'phongBans', 'tongNguoiDung', 'dangHoatDong', 'daKhoa'
        ));
    }

    public function create()
    {
        // Lấy danh sách nhân viên chưa có tài khoản
        $nhanViens = NhanVien::whereDoesntHave('user')
            ->where('trang_thai', 'dang_lam_viec')
            ->paginate(10);
        
        // Lấy danh sách phòng ban chưa có tài khoản
        $phongBans = PhongBan::chuaCoTaiKhoan()->paginate(10);

        return view('admin.nguoi-dung.create', compact('nhanViens', 'phongBans'));
    }

    public function createPhongBanAccount(PhongBan $phongBan)
    {
        try {
            // Tạo tài khoản cho phòng ban
            $user = new User();
            $user->name = $phongBan->ma_phong . $phongBan->ten_phong;
            $user->email = $phongBan->email_du_kien;
            $user->password = Hash::make('12345'); // Mật khẩu mặc định
            $user->phong_ban_id = $phongBan->id;
            $user->is_phong_ban = true;
            $user->is_active = true;
            $user->save();

            // Gán vai trò cho tài khoản phòng ban
            $user->assignRole('Phòng ban');

            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('success', 'Tạo tài khoản phòng ban thành công!');

        } catch (\Exception $e) {
            \Log::error('Lỗi khi tạo tài khoản phòng ban: ' . $e->getMessage());
            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function resetPasswordPhongBan(User $user)
    {
        try {
            if (!$user->is_phong_ban) {
                throw new \Exception('Chỉ có thể reset mật khẩu cho tài khoản phòng ban');
            }

            $user->password = Hash::make('12345');
            $user->save();

            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('success', 'Đặt lại mật khẩu về mặc định thành công!');

        } catch (\Exception $e) {
            \Log::error('Lỗi khi reset mật khẩu phòng ban: ' . $e->getMessage());
            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function destroyPhongBan(User $user)
    {
        try {
            if (!$user->is_phong_ban) {
                throw new \Exception('Chỉ có thể xóa tài khoản phòng ban');
            }

            // Xóa user
            $user->delete();

            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('success', 'Đã xóa tài khoản phòng ban thành công');

        } catch (\Exception $e) {
            \Log::error('Lỗi khi xóa tài khoản phòng ban: ' . $e->getMessage());
            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
{
    $request->validate([
        'nhan_vien_ids' => 'required|array|min:1',
        'nhan_vien_ids.*' => 'exists:nhan_viens,id'
    ], [
        'nhan_vien_ids.required' => 'Vui lòng chọn ít nhất một nhân viên',
        'nhan_vien_ids.*.exists' => 'Một số nhân viên không tồn tại'
    ]);

    $successCount = 0;
    $errorMessages = [];

    DB::beginTransaction();
    try {
        foreach ($request->nhan_vien_ids as $nhanVienId) {
            $nhanVien = NhanVien::find($nhanVienId);
            
            if (!$nhanVien) {
                $errorMessages[] = "Không tìm thấy nhân viên có ID: {$nhanVienId}";
                continue;
            }

            // Tạo email từ tên và mã nhân viên
            $email = strtolower(Str::slug($nhanVien->ho_ten, '_')) . '_' . $nhanVien->ma_nhan_vien . '@gmail.com';
            
            // Kiểm tra email đã tồn tại chưa
            if (User::where('email', $email)->exists()) {
                $errorMessages[] = "Email {$email} đã tồn tại";
                continue;
            }

            // Tạo tài khoản mới
            $user = User::create([
                'name' => $nhanVien->ho_ten,
                'email' => $email,
                'password' => Hash::make('12345'), // Mật khẩu mặc định
                'nhan_vien_id' => $nhanVien->id,
                'is_active' => true,
                'trang_thai' => 'dang_hoat_dong'
            ]);

            // Gán quyền mặc định (nếu cần)
            // $user->assignRole('nhan_vien');

            $successCount++;
        }

        DB::commit();

        if (count($errorMessages) > 0) {
            return redirect()
                ->route('admin.nguoi-dung.create')
                ->with('warning', 'Đã tạo thành công ' . $successCount . ' tài khoản. ' . 
                       'Có ' . count($errorMessages) . ' lỗi xảy ra: ' . implode(', ', $errorMessages));
        }

        return redirect()
            ->route('admin.nguoi-dung.index')
            ->with('success', 'Đã tạo thành công ' . $successCount . ' tài khoản người dùng.');

    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()
            ->route('admin.nguoi-dung.create')
            ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
    }
}

    public function resetPassword($id)
{
    $user = User::findOrFail($id);

    if ($user->role === 'admin') {
        return response()->json([
            'success' => false,
            'message' => 'Không thể reset mật khẩu tài khoản admin.'
        ], 403);
    }

    try {
        $user->update([
            'password' => Hash::make('12345'),
            'password_changed_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'message' => "Đã đặt lại mật khẩu về mặc định 12345."
        ]);

    } catch (\Exception $e) {
        \Log::error('Lỗi khi reset mật khẩu: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi reset mật khẩu'
        ], 500);
    }
}


    /** 🔒 Mở/Khóa tài khoản */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return back()->with('error', 'Không thể khóa hoặc mở khóa tài khoản admin.');
        }

        $user->is_active = !$user->is_active;
        $user->save();

        $trangThai = $user->is_active ? 'hoạt động' : 'bị khóa';

        return back()->with('success', "Tài khoản {$user->name} đã được cập nhật trạng thái: {$trangThai}.");
    }

 /** 🗑️ Xóa tài khoản */
    /**
     * Store new department accounts.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function storePhongBan(Request $request)
{
    $request->validate([
        'phong_ban_ids' => 'required|array',
        'phong_ban_ids.*' => 'exists:phong_bans,id',
    ]);

    DB::beginTransaction();
    try {
        $phongBans = PhongBan::whereIn('id', $request->phong_ban_ids)
            ->whereDoesntHave('user')
            ->get();

        $createdCount = 0;

        foreach ($phongBans as $phongBan) {
            $email = $phongBan->email_du_kien ?? $phongBan->getEmailDuKienAttribute();
            
            if (User::where('email', $email)->exists()) {
                continue;
            }

            User::create([
                'name' => $phongBan->ma_phong . ' - ' . $phongBan->ten_phong,
                'email' => $email,
                'password' => Hash::make('12345'),
                'phong_ban_id' => $phongBan->id,
                'is_phong_ban' => true,
                'is_active' => true,
                'role' => 'phong_ban',
            ]);

            $createdCount++;
        }

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Đã tạo ' . $createdCount . ' tài khoản phòng ban thành công!',
            'created_count' => $createdCount
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Lỗi khi tạo tài khoản phòng ban: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
        ], 500);
    }
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
        $user = User::findOrFail($id);

        if ($user->role === 'admin') {
            return redirect()
                ->route('admin.nguoi-dung.index')
                ->with('error', 'Không thể xóa tài khoản admin');
        }

        // Xóa user
        $user->delete();

        return redirect()
            ->route('admin.nguoi-dung.index')
            ->with('success', 'Đã xóa tài khoản thành công');

    } catch (\Exception $e) {
        \Log::error('Lỗi khi xóa người dùng: ' . $e->getMessage());
        return redirect()
            ->route('admin.nguoi-dung.index')
            ->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
    }
}
}