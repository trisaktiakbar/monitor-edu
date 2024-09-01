<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cctv;
use Illuminate\Http\Request;

class CctvController extends Controller
{
    public function index()
    {
        $cctvs = Cctv::latest()->get();
        return view('admin.cctv.index', compact('cctvs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255']
        ]);

        Cctv::create([
            'name' => $request->name
        ]);

        return redirect()->route('admin.cctv');
    }
}
