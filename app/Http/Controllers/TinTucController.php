<?php

namespace App\Http\Controllers;

use App\Models\TinTuc;
use Illuminate\Http\Request;
use App\Models\DanhMuc;
class TinTucController extends Controller
{
    public function index(Request $request)
{
    $keyword = $request->input('q'); // lấy từ khóa tìm kiếm

    $dsTin = \App\Models\TinTuc::query()
        ->when($keyword, function ($query, $keyword) {
            return $query->where('tieude', 'like', "%{$keyword}%");
        })
        ->orderByDesc('ngaydang')
        ->orderByDesc('id')
        ->paginate(6)
        ->withQueryString(); // giữ tham số q khi chuyển trang

    return view('tintuc.index', compact('dsTin', 'keyword'));
}

    public function show($id)
    {

        $tin = TinTuc::findOrFail($id);
        return view('tintuc.chitiet', compact('tin'));
    }
    public function theoDanhMuc($id)
{
    $danhMuc = DanhMuc::findOrFail($id);
    $dsTin = TinTuc::where('danhmuc_id', $id)
        ->orderByDesc('ngaydang')
        ->paginate(9);

    return view('tintuc.index', compact('dsTin', 'danhMuc'));
}
}
