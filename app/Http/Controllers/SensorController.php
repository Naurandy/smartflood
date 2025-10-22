<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorController extends Controller
{
    public function sensor() {
        return view('sensor');
    }
    public function hasilsensor(Request $request) {
        
        $lokasi = $request->input('lokasi');
        $teknologi = $request->input('teknologi');

        return view('hasil', compact('lokasi', 'teknologi'));
    }
}
    