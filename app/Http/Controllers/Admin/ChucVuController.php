<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChucVu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ChucVuController extends Controller
{
    public function index(Request $request)
    {
        $query = ChucVu::query();
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where('ten_chuc_vu', 'like', '%' . $search . '%');
        }

        // Sort by ID in ascending order by default
        $query->orderBy('id', 'asc');
        
        $chucVus = $query->paginate(10);
        
        return view('admin.chuc-vu.index', compact('chucVus'));
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'ten_chuc_vu' => 'required|unique:chuc_vus,ten_chuc_vu|max:255',
        ]);

        try {
            ChucVu::create($validated);
            return response()->json([
                'success' => true,
                'message' => 'Thêm chức vụ thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ten_chuc_vu' => [
                'required',
                'max:255',
                Rule::unique('chuc_vus', 'ten_chuc_vu')->ignore($id)
            ],
        ]);

        try {
            $chucVu = ChucVu::findOrFail($id);
            $chucVu->update($validated);
            
            return response()->json([
                'success' => true,
                'message' => 'Cập nhật chức vụ thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $chucVu = ChucVu::findOrFail($id);
            $chucVu->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Xóa chức vụ thành công!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa chức vụ: ' . $e->getMessage()
            ], 500);
        }
    }
}