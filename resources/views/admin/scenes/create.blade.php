@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Tambah Scene</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('scenes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Judul Scene</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" id="type" class="form-control" value="{{ old('type') }}" required>
        </div>

        <div class="mb-3">
            <label for="hfov" class="form-label">HFOV</label>
            <input type="number" name="hfov" id="hfov" class="form-control" value="{{ old('hfov', 90) }}" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="yaw" class="form-label">Yaw</label>
            <input type="number" name="yaw" id="yaw" class="form-control" value="{{ old('yaw', 0) }}" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="pitch" class="form-label">Pitch</label>
            <input type="number" name="pitch" id="pitch" class="form-control" value="{{ old('pitch', 0) }}" step="0.01" required>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Scene</label>
            <input type="file" name="image" id="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
