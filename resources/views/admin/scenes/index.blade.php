@extends('admin.main')
@section('title', 'Daftar Scene')
@section('content')

<a href="{{ route('scenes.create') }}" class="btn btn-success mb-3">Tambah Scene</a>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@php
    use Illuminate\Support\Str;
@endphp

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
        @foreach($scenes as $scene)
        <tr>
            <td>{{ $scene->id }}</td>
            <td>{{ $scene->title }}</td>
            <td>
                @if($scene->image)
                    @php
                        // Jika image sudah punya path lengkap gunakan langsung,
                        // kalau cuma nama file, tambahkan folder images/scenes/
                        $imagePath = Str::startsWith($scene->image, 'images/scenes/')
                            ? $scene->image
                            : 'images/scenes/' . $scene->image;
                    @endphp
                    <img src="{{ asset($imagePath) }}" width="120" alt="{{ $scene->title }}">
                @else
                    <span class="text-muted">Tidak ada gambar</span>
                @endif
            </td>
            <td>
                <a href="{{ route('scenes.edit', $scene->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('scenes.destroy', $scene->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Hapus Scene ini?')" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection
