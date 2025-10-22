<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SmartfloodController extends Controller
{
    public function home() {
        return view('home');
    }
    
    public function tentang(Request $request) {
        $tujuan = $request->input('tujuan');
        $lokasi = $request->input('lokasi');
        $teknologi = $request->input('teknologi');

        return view('tentang', compact('tujuan', 'lokasi', 'teknologi'));
    }
}
