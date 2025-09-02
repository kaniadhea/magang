<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Scene;
use App\Models\Hotspot;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data scenes & hotspots dari DB
        $scenes = Scene::all();
        $hotspots = Hotspot::all();
        $fscene = Scene::first(); // scene pertama

        // Kirim ke view
        return view('home', compact('scenes','hotspots','fscene'));
    }
}
