<?php

namespace App\Http\Controllers\Quanlyphongban;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class QuanlyphongbanDashboardController extends Controller
{
    public function index()
    {
        return view('quanlyphongban.dashboard');
    }
    public function chamCong()
    {
        return view('quanlyphongban.chamcong');
    }
    public function chamCongStore(Request $request)
    {
        
    }


}