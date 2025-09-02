<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Scene;

class SceneController extends Controller
{
    // Tampilkan daftar semua scene
    public function index()
    {
        $scenes = Scene::all();
        return view('admin.scenes.index', compact('scenes'));
    }

    // Form tambah scene
    public function create()
    {
        return view('admin.scenes.create');
    }

    // Simpan scene baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|string|max:100',
            'hfov'  => 'required|numeric',
            'yaw'   => 'required|numeric',
            'pitch' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,webp',
        ]);

        $scene = new Scene();
        $scene->title = $request->title;
        $scene->type  = $request->type;
        $scene->hfov  = $request->hfov;
        $scene->yaw   = $request->yaw;
        $scene->pitch = $request->pitch;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/scenes'), $filename);
            $scene->image = 'images/scenes/' . $filename;
        }

        $scene->save();

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Scene berhasil ditambahkan');
    }

    // Form edit scene
    public function edit(Scene $scene)
    {
        return view('admin.scenes.edit', compact('scene'));
    }

    // Update scene
    public function update(Request $request, Scene $scene)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type'  => 'required|string|max:100',
            'hfov'  => 'required|numeric',
            'yaw'   => 'required|numeric',
            'pitch' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpg,png,jpeg,gif,webp',
        ]);

        $scene->title = $request->title;
        $scene->type  = $request->type;
        $scene->hfov  = $request->hfov;
        $scene->yaw   = $request->yaw;
        $scene->pitch = $request->pitch;

        if ($request->hasFile('image')) {
            // Hapus gambar lama kalau ada
            if ($scene->image) {
                $oldPath = public_path($scene->image);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            $file = $request->file('image');
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('images/scenes'), $filename);
            $scene->image = 'images/scenes/' . $filename;
        }

        $scene->save();

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Scene berhasil diupdate');
    }

    // Hapus scene
    public function destroy(Scene $scene)
    {
        if ($scene->image) {
            $path = public_path($scene->image);
            if (file_exists($path)) {
                unlink($path);
            }
        }

        $scene->delete();

        // Redirect ke dashboard dengan pesan sukses
        return redirect()->route('admin.dashboard')->with('success', 'Scene berhasil dihapus');
    }
}
