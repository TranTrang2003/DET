<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class BaoCaoController extends Controller
{
    public function index()
    {
        return view('admin.bao-cao.index');
    }

    public function create()
    {
        return view('admin.bao-cao.create');
    }

    public function store(Request $request)
    {
        // Xử lý thêm mới báo cáo
    }

    public function show($id)
    {
        return view('admin.bao-cao.show', compact('id'));
    }

    public function edit($id)
    {
        return view('admin.bao-cao.edit', compact('id'));
    }

    public function update(Request $request, $id)
    {
        // Xử lý cập nhật báo cáo
    }

    public function destroy($id)
    {
        // Xử lý xóa báo cáo
    }
}