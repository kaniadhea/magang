@extends('admin.main')

@section('title', 'Dashboard Admin')

@section('content')
<div class="row">
    <!-- Jumlah Scene -->
    <div class="col-md-6">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h3>Jumlah Scene</h3>
                <h2>{{ $jumlahScene }}</h2>
                <a href="{{ route('scenes.index') }}" class="btn btn-primary mt-2">Kelola Scene</a>
            </div>
        </div>
    </div>

    <!-- Jumlah Hotspot -->
    <div class="col-md-6">
        <div class="card text-center mb-3">
            <div class="card-body">
                <h3>Jumlah Hotspot</h3>
                <h2>{{ $jumlahHotspot }}</h2>
                <a href="{{ route('hotspots.index') }}" class="btn btn-primary mt-2">Kelola Hotspot</a>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Ringkas Scene -->
<div class="row mt-4">
    <div class="col-md-12">
        <h4>Daftar Scene</h4>
        <a href="{{ route('scenes.create') }}" class="btn btn-success mb-2">Tambah Scene</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach(App\Models\Scene::all() as $scene)
                <tr>
                    <td>{{ $scene->id }}</td>
                    <td>{{ $scene->title }}</td>
                    <td>
                        @if($scene->image && file_exists(public_path($scene->image)))
                            <img src="{{ asset($scene->image) }}" alt="{{ $scene->title }}" width="80">
                        @else
                            <span class="text-muted">Tidak ada gambar</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('scenes.edit', $scene->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('scenes.destroy', $scene->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus Scene ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Ringkas Hotspot -->
<div class="row mt-4">
    <div class="col-md-12">
        <h4>Daftar Hotspot</h4>
        <a href="{{ route('hotspots.create') }}" class="btn btn-success mb-2">Tambah Hotspot</a>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Scene</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach(App\Models\Hotspot::all() as $hotspot)
                <tr>
                    <td>{{ $hotspot->id }}</td>
                    <td>{{ $hotspot->name }}</td>
                    <td>{{ $hotspot->scene?->title ?? '-' }}</td>
                    <td>
                        <a href="{{ route('hotspots.edit', $hotspot->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('hotspots.destroy', $hotspot->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus Hotspot ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
