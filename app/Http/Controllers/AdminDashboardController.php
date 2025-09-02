<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Scene;
use App\Models\Hotspot;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Hitung jumlah scene dan hotspot
        $jumlahScene = Scene::count();
        $jumlahHotspot = Hotspot::count();

        // Kirim ke view
        return view('admin.dashboard', compact('jumlahScene', 'jumlahHotspot'));
    }
}
