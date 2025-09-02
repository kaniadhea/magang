<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Hotspot;
use App\Models\Scene;

class HotspotController extends Controller
{
    // Tampilkan daftar hotspot
    public function index()
    {
        $hotspots = Hotspot::with('scene')->get();
        return view('admin.hotspots.index', compact('hotspots'));
    }

    // Form tambah hotspot
    public function create()
    {
        $scenes = Scene::all();
        return view('admin.hotspots.create', compact('scenes'));
    }

    // Simpan hotspot baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'scene_id' => 'required|exists:scenes,id',
            'description' => 'nullable|string',
        ]);

        Hotspot::create([
            'name' => $request->name,
            'scene_id' => $request->scene_id,
            'description' => $request->description,
        ]);

        return redirect()->route('hotspots.index')->with('success', 'Hotspot berhasil ditambahkan');
    }

    // Form edit hotspot
    public function edit(Hotspot $hotspot)
    {
        $scenes = Scene::all();
        return view('admin.hotspots.edit', compact('hotspot', 'scenes'));
    }

    // Update hotspot
    public function update(Request $request, Hotspot $hotspot)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'scene_id' => 'required|exists:scenes,id',
            'description' => 'nullable|string',
        ]);

        $hotspot->update([
            'name' => $request->name,
            'scene_id' => $request->scene_id,
            'description' => $request->description,
        ]);

        return redirect()->route('hotspots.index')->with('success', 'Hotspot berhasil diupdate');
    }

    // Hapus hotspot
    public function destroy(Hotspot $hotspot)
    {
        $hotspot->delete();
        return redirect()->route('hotspots.index')->with('success', 'Hotspot berhasil dihapus');
    }
}
