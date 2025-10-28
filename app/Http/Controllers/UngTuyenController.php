<?php

namespace App\Http\Controllers;

use App\Models\UngVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Events\NewApplicant;


class UngTuyenController extends Controller
{
    public function create()
    {
        return view('dangky');
    }

    public function store(Request $request)
    {
        try {
            Log::info('Dữ liệu form đã gửi:', $request->all());

            $validated = $request->validate([
                'ho_ten' => 'required|string|max:255',
                'ngay_sinh' => 'required|date|before:today',
                'gioi_tinh' => 'required|in:nam,nu,khac',
                'sdt' => 'required|string|max:15',
                'email' => 'required|email|unique:ung_viens,email',
                'cccd' => 'required|string|min:5|max:18',
                'dia_chi' => 'required|string|max:255',
                'vi_tri_ung_tuyen' => 'required|in:Nhân viên,Trưởng phòng',
                'kinh_nghiem' => 'required|string|max:100',
                'cv' => 'required|file|mimes:pdf,doc,docx|max:5120',
                'ghi_chu' => 'nullable|string',
            ], [
                'required' => 'Trường :attribute không được để trống',
                'email' => 'Địa chỉ email không hợp lệ',
                'unique' => ':attribute đã được sử dụng',
                'mimes' => 'Chỉ chấp nhận file PDF, DOC hoặc DOCX',
                'max' => [
                    'file' => 'Kích thước file không được vượt quá 5MB'
                ],
            ]);

            Log::info('Xác thực dữ liệu thành công');

            // Xử lý upload file CV
            $cvPath = $request->file('cv')->store('cv', 'public');

            // Lưu thông tin ứng viên
            $ungVien = new UngVien();
            $ungVien->ho_ten = $validated['ho_ten'];
            $ungVien->ngay_sinh = $validated['ngay_sinh'];
            $ungVien->gioi_tinh = $validated['gioi_tinh'];
            $ungVien->sdt = $validated['sdt'];
            $ungVien->email = $validated['email'];
            $ungVien->cccd = $validated['cccd'];
            $ungVien->dia_chi = $validated['dia_chi'];
            $ungVien->vi_tri_ung_tuyen = $validated['vi_tri_ung_tuyen'];
            $ungVien->kinh_nghiem = $validated['kinh_nghiem'];
            $ungVien->cv_path = $cvPath;
            $ungVien->ghi_chu = $validated['ghi_chu'] ?? null;
            $ungVien->trang_thai = 'dang_xu_ly';
            $ungVien->save();


            Log::info('Lưu dữ liệu thành công', ['ung_vien_id' => $ungVien->id]);

            return redirect()->route('dang-ky')
                ->with('success', 'Đơn ứng tuyển của bạn đã được gửi thành công! Chúng tôi sẽ liên hệ với bạn trong thời gian sớm nhất.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Lỗi xác thực: ' . $e->getMessage(), ['errors' => $e->errors()]);
            return redirect()->back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Lỗi khi lưu dữ liệu: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Có lỗi xảy ra khi gửi đơn. Vui lòng thử lại sau.')
                ->withInput();
        }

    }
}