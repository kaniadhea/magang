@extends('admin.main')
@section('title', 'Edit Scene')
@section('content')

<div class="container mt-4">
    <h2 class="mb-4">Edit Scene</h2>

    <a href="{{ route('scenes.index') }}" class="btn btn-secondary mb-3">Kembali</a>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('scenes.update', $scene->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="title" class="form-label">Judul Scene</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $scene->title) }}" required>
            </div>

            <div class="col-md-6">
                <label for="type" class="form-label">Type</label>
                <input type="text" name="type" id="type" class="form-control" value="{{ old('type', $scene->type) }}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="hfov" class="form-label">HFOV</label>
                <input type="number" name="hfov" id="hfov" class="form-control" value="{{ old('hfov', $scene->hfov) }}" required>
            </div>
            <div class="col-md-4">
                <label for="yaw" class="form-label">Yaw</label>
                <input type="number" name="yaw" id="yaw" class="form-control" value="{{ old('yaw', $scene->yaw) }}" required>
            </div>
            <div class="col-md-4">
                <label for="pitch" class="form-label">Pitch</label>
                <input type="number" name="pitch" id="pitch" class="form-control" value="{{ old('pitch', $scene->pitch) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Gambar Scene (opsional)</label>
            <input type="file" name="image" id="image" class="form-control">
            @if($scene->image)
                <div class="mt-2">
                    <img src="{{ asset($scene->image) }}" width="80" alt="{{ $scene->title }}">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-primary">Update Scene</button>
    </form>
</div>

@endsection
