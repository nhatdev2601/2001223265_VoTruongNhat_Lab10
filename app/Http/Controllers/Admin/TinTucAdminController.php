<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TinTuc;
use Illuminate\Http\Request;

class TinTucAdminController extends Controller
{
    public function index()
    {
        $dsTin = TinTuc::orderByDesc('id')->paginate(10);
        return view('admin.tintuc.index', compact('dsTin'));
    }

    public function create()
    {
        return view('admin.tintuc.create');
    }

    public function edit($id)
    {
        $tin = TinTuc::findOrFail($id);
        return view('admin.tintuc.edit', compact('tin'));
    }
}
