@extends('admin.main')
@section('title', 'Edit Hotspot')
@section('content')

<a href="{{ route('hotspots.index') }}" class="btn btn-secondary mb-3">Kembali</a>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('hotspots.update', $hotspot->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Hotspot</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $hotspot->name) }}" required>
    </div>
    <div class="mb-3">
        <label>Scene</label>
        <select name="scene_id" class="form-control" required>
            <option value="">-- Pilih Scene --</option>
            @foreach($scenes as $scene)
                <option value="{{ $scene->id }}" {{ old('scene_id', $hotspot->scene_id) == $scene->id ? 'selected' : '' }}>
                    {{ $scene->title }}
                </option>
            @endforeach
        </select>
    </div>
    <button class="btn btn-primary">Update</button>
</form>

@endsection
