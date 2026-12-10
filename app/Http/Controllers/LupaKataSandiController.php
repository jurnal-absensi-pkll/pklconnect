<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LupaKataSandiController extends Controller
{
    public function index()
    {
        return view('auth.lupa-password');
    }

    public function send(Request $request)
    {
        $request->validate([
            'identitas' => 'required|string',
        ]);

        return back()->with(
            'status',
            'Permintaan pemulihan akun diterima. Silakan hubungi Admin PKL sekolah untuk bantuan pengaturan ulang kata sandi.'
        );
    }
}
